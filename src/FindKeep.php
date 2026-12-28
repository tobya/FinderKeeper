<?php

namespace Tobya\FinderKeeper;


  use Illuminate\Support\Str;
  use Illuminate\Support\Facades\Cache;

  class FindKeep
  {
      public bool $exists = false;

      public function __construct(public string|int|null $class_name = null)
      {
          $this->exists = class_exists($this->class_name, true);
          if (!$this->exists) {
              throw new \Exception("Class {$this->class_name} does not exist");
          }
      }

      /**
       * This function does the heavy lifting.  It checks for a class in App or App\Models matching the
       * passed in name.  Then creates a version of FindKeep that finds(!) that class.  Ensuring classes
       * are only ever looked up once.
       * @param $method
       * @param $parameters
       * @return \Illuminate\Foundation\Application|mixed|object|string|null
       * @throws \Exception
       */
      public static function __callStatic($method, $parameters)
      {
          // See if we are being asked to load a list.
          if (Str::of($method)->lower()->endsWith('list')) {
              // parameter 1 should be an array or list.
              if (count($parameters[0]) === 0) {
                  return;
              }
              return self::ListFunction($method, $parameters[0]);
          }

          $id = null;

          // generate a class name that exists  from input.
          $fqcn = self::extractFQCN($method, $parameters);

          // can pass in id as first parameter
          if (count($parameters) > 0) {
              $id = $parameters[0];
          }

          /**
           * If model string exists create a finderkeeper service instance in the container
           * that generates this model.  This is what is returned.  If id was passed in
           * store the model but simply get the instance of the model and return it.
           */
          if (class_exists($fqcn)) {
              $ksfqcn = 'FinderKeeperService_' . $fqcn;

              if (app()->has($ksfqcn)) {
                  if (!is_null($id)) {
                      return app($ksfqcn)->find($id);
                  }
                  return app($ksfqcn);
              }

              // set in container
              app()->singleton($ksfqcn, function () use ($fqcn) {
                  return new  self($fqcn);
              });

              if (!is_null($id)) {
                  return app($ksfqcn)->find($id);
              }
              return app($ksfqcn);

          } else {
              throw new \Exception("Class {$fqcn} does not exist");
          }
      }

      /**
       * Find the model or return previous model that has been retrieved.
       * @param int $id
       * @return null
       */
      public function Find(int $id)
      {
          if ($this->exists) {


              // find cached model and return
              return Cache::store('array')->Remember(self::class . $this->class_name . $id, 10,
                  function () use ($id) {
                 // ray('should never run', self::class . $this->class_name . $id);
                      return $this->class_name::find($id);
                  }
              );
          }

          return null;

      }

      public static function ListFunction(string $listed_class_name, $list)
      {
          $cn = Str::of($listed_class_name)->substr(0,strlen($listed_class_name) - 4 /* list */);
          $fqcn = self::extractFQCN($cn);

          self::RetrieveModelList($fqcn, $list);

      }

      /**
       * Given the class name and a list of ids load the models and cache.
       * @param string $fqclass_name
       * @param iterable $list
       * @return void
       */
      public static function RetrieveModelList(string $fqclass_name, iterable $list)
      {

          // get first model so we can get primaryKey
          $model =     $fqclass_name::Find($list[0]);
          $identity_field = $model->getKeyName();

          $model_list = $fqclass_name::whereIn($identity_field, $list)->get();
          foreach ($model_list as $model) {

              Cache::store('array')->Remember(self::class . $fqclass_name . $model->id, 10,

                  function () use ($model, $fqclass_name) {
                      return $model;
                  }
              );
          }
      }


      /**
       * Given a Class name, search for it in App or Models
       * @param $method
       * @param $parameters
       * @return mixed|string
       */
      private static function extractFQCN($method, $parameters = [])
      {
          $nmfqcn = '\App\\' . $method;
          $fqcn = '\App\Models\\' . $method;


          // can pass in fqcn as second parameter if class is not in \App\Model
          if (count($parameters) > 1) {
              $fqcn = $parameters[1];
          }

          if (class_exists($nmfqcn, true)) {
              $fqcn = $nmfqcn;
          }

          return $fqcn;
      }

  }

