<?php
 
 namespace Fr3on\Prism\Rules;
 
 use Illuminate\Database\Eloquent\Model;
 
 class UnguardedModelRule implements PrismRule
 {
     public function name(): string
     {
         return 'unguarded_model';
     }
 
     public function check(Model $model): array
     {
         $severity = config('prism.rules.' . $this->name(), 'error');
         if ($severity === 'ignore') {
             return [];
         }
 
         $fillable = $model->getFillable();
 
         if (! $model->isGuarded('*') || count($model->getGuarded()) === 0) {
             if (empty($fillable)) {
                 return [
                     new RuleResult(
                         $severity,
                         'unguarded model ($guarded = []) with no $fillable defined — full mass-assignment exposure',
                         '$guarded = []'
                     ),
                 ];
             }
         }
 
         return [];
     }
 }
