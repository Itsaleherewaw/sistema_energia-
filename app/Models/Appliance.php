<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Appliance extends Model
{
    protected $fillable = ['name','quantity','power_w','hours','days_per_week','is_adjustable'];
    protected $casts = ['is_adjustable' => 'boolean'];

    /** kWh/día promedio = cant × P × h × días/sem ÷ 1000 ÷ 7 */
    public function dailyKwh(): float
    {
        return $this->quantity * $this->power_w * $this->hours * $this->days_per_week / 1000 / 7;
    }
    public function monthlyKwh(int $days = 30): float { return $this->dailyKwh() * $days; }
}
