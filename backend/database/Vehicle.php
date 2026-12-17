<?php

namespace Backend\database;

use Backend\support\Model;

class Vehicle extends Model
{
   protected $table = 'vehicles';
   protected array $safe = ['id', 'created_at,update_at,user_id'];
   public function required(array $data): ?string
   {
      $dados = ["brand_id", "model_id", "color", "plate", "seats"];
      foreach ($dados as $values) {
         if (empty($data[$values])) {
            return "O campo {$values} é obrigatorio";
         }
      }
      if (empty(matriculaValida($data["plate"]))) {
         return "O Formato da Matricula não foi aceite LD-12-34-AB";
      }
      return null;
   }
   public function bootstrap(array $data): bool
   {
      $errors = $this->required($data);
      if ($errors !== null) {
         $this->fail = $errors;
         return false;
      }
      foreach ($data as $key => $value) {
         if (in_array($key,$data)) {
            $this->$key = trim($value);
         }
      }
      if ($this->save()) {
         echo  "Veiculo adicionado com sucesso";
         return true;
      }
      echo "Falha no registro";
      return false;
   }
}
