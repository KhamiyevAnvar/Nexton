<?php


namespace App\SelectData;

class ProductStatus
{
   public static function getProductStatusName($status = 1)
   {
      $data = [

         [
            'id' => 1,
            'name' => 'published',
            'color' => 'success'
         ],
         [
            'id' => 2,
            'name' => 'scheduled',
            'color' => 'primary'
         ],
         [
            'id' => 3,
            'name' => 'inactive',
            'color' => 'danger'
         ],


      ];

      if ($status) {
         foreach ($data as $datum) {
            if ($datum['id'] == $status) {
               return $datum['name'];
            }
         }
      }

      return  null;
   }

   public static function getProductStatusId($status)
   {
      $data = [

         [
            'id' => 1,
            'name' => 'published'
         ],
         [
            'id' => 2,
            'name' => 'scheduled'
         ],
         [
            'id' => 3,
            'name' => 'inactive'
         ],

      ];

      if ($status) {
         foreach ($data as $datum) {
            if ($datum['name'] == $status) {
               return $datum['id'];
            }
         }
      }

      return  null;
   }

   public static function getProductDetailStatusName($status = 1)
   {
      $data = [

         [
            'id' => 1,
            'name' => 'Published',
            'color' => 'success'
         ],
         [
            'id' => 2,
            'name' => 'Scheduled',
            'color' => 'primary'
         ],
         [
            'id' => 3,
            'name' => 'Inactive',
            'color' => 'danger'
         ],


      ];

      if ($status) {
         foreach ($data as $datum) {
            if ($datum['id'] == $status) {
               return $datum;
            }
         }
      }

      return  null;
   }

   public static function getCustomerStatusName($status = 1)
   {
      $data = [
         [
            'id' => 1,
            'name' => 'Active',
            'color' => 'success'
         ],
         [
            'id' => 2,
            'name' => 'Locked',
            'color' => 'danger'
         ],
      ];

      if ($status) {
         foreach ($data as $datum) {
            if ($datum['id'] == $status) {
               return $datum;
            }
         }
      }

      return  null;
   }

   public  static function getOrderStatusName($status = 1)
   {
      $data = [

         [
            'id' => 1,
            'name' => 'pending'
         ],
         [
            'id' => 2,
            'name' => 'onDelivery'
         ],
         [
            'id' => 3,
            'name' => 'delivered'
         ],


      ];

      if ($status) {
         foreach ($data as $datum) {
            if ($datum['id'] == $status) {
               return $datum['name'];
               break;
            }
         }
      }

      return  null;
   }

   public  static function getAdminOrderStatusName($status = 1)
   {
      $data = [

         [
            'id' => 1,
            'name' => 'Pending',
            'color' => 'warning'
         ],
         [
            'id' => 2,
            'name' => 'Prosessing',
            'color' => 'primary'
         ],
         [
            'id' => 3,
            'name' => 'Delivering',
            'color' => 'primary'
         ],
         [
            'id' => 4,
            'name' => 'Delivered',
            'color' => 'success'
         ],
         [
            'id' => 5,
            'name' => 'Completed	',
            'color' => 'success'
         ],
         [
            'id' => 6,
            'name' => 'Rejected',
            'color' => 'danger'
         ],
      ];

      if ($status) {
         foreach ($data as $datum) {
            if ($datum['id'] == $status) {
               return $datum;
               break;
            }
         }
      }

      return  null;
   }
};
