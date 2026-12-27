<?php

namespace Tobya\FinderKeeper;


  use Illuminate\Support\Str;
  use Illuminate\Support\Facades\Cache;

  class FinderKeeper
  {
      public bool $exists = false;

      public function __construct(public string|int|null $class_name = null)
      {
          $this->exists = class_exists($this->class_name, true);
          if (!$this->exists) {
              throw new \Exception("Class {$this->class_name} does not exist");
          }
      }

      public static function __callStatic($method, $parameters)
      {
        //  ray($method, $parameters);
          if (Str::of($method)->lower()->endsWith('list')) {
             // ray('in here');
              return self::ListFunction($method, $parameters[0]);
          }

          $id = null;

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


      public static function RetrieveModelList(string $fqclass_name, iterable $list)
      {
        //  ray($list, $list[0]);
          $model =     $fqclass_name::Find($list[0]);
        //  ray($model);
          $identity_field = $model->getKeyName();

          $model_list = $fqclass_name::whereIn($identity_field, $list)->get();
         //   ray($model_list, $model);
          foreach ($model_list as $model) {

              Cache::store('array')->Remember(self::class . $fqclass_name . $model->id, 10,

                  function () use ($model, $fqclass_name) {
                //  ray('list', self::class . $fqclass_name . $model->id);
                      return $model;
                  }
              );
          }
      }

      public static function ListFunction(string $class_name, $list)
      {
          $cn = Str::of($class_name)->substr(0,strlen($class_name) - 4 /* list */);
          $fqcn = self::extractFQCN($cn);

          self::RetrieveModelList($fqcn, $list);

      }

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

