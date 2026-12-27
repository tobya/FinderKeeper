<?php

namespace Tobya\FinderKeeper;


  use Illuminate\Support\Facades\Cache;

  class FinderKeeper
  {
      public bool $exists = false;

      public function __construct(  public  string | int | null $class_name = null   )
      {
          $this->exists = class_exists($this->class_name, true);
          if (!$this->exists) {
              throw new \Exception("Class {$this->class_name} does not exist");
          }
      }

      public static function __callStatic($method, $parameters)
      {
          $nmfqcn = '\App\\' . $method;
          $fqcn = '\App\Models\\' . $method;
          $id = null;

          // can pass in id as first parameter
          if (count($parameters) > 0) {
              $id = $parameters[0];
          }

          // can pass in fqcn as second parameter if class is not in \App\Model
          if (count($parameters) > 1) {
              $fqcn = $parameters[1];
          }

          if (class_exists($nmfqcn, true)) {
              $fqcn = $nmfqcn;
          }

          /**
           * If model string exists create a finderkeeper service instance in the container
           * that generates this model.  This is what is returned.  If id was passed in
           * store the model but simply get the instance of the model and return it.
           */
          if (class_exists($fqcn )) {
              $ksfqcn =  'FinderKeeperService_' . $fqcn;

              if (app()->has($ksfqcn)){
                  if (!is_null($id))
                  {
                      return app($ksfqcn)->find($id);
                  }
                return app($ksfqcn);
              }

             // set in container
             app()->singleton($ksfqcn ,function () use ($fqcn) {
                return new  self($fqcn);
             });

            if (!is_null($id))
            {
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
               return Cache::store('array')->Remember(self::class . $id,10,
                                function() use ($id)
                                {
                                    return $this->class_name::find($id);
                                 }
                              );
          }

          return null;

      }



  }

