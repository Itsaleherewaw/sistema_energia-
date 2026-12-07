<?php
namespace Database\Seeders;
use App\Models\Appliance;
use Illuminate\Database\Seeder;

class ApplianceSeeder extends Seeder
{
    public function run(): void
    {
        // [nombre, cant, W, h/día de uso, días/sem, ajustable]
        $rows = [
            ['Refrigerador (compresor; tiempo equivalente)',1,120,7,7,0],
            ['Iluminación LED (8 lámparas de 10 W)',8,10,5,7,0],
            ['Televisor LED',1,100,4,7,1],
            ['Lavadora (ciclo)',1,330,1,3,0],
            ['Horno microondas',1,1000,0.2,7,0],
            ['Computadoras portátiles',2,60,3,5,0],
            ['Cargadores de celulares',4,5,2,7,0],
            ['Router de internet',1,12,24,7,0],
            ['Hervidor eléctrico',1,1200,0.25,7,0],
            ['Arrocera eléctrica',1,700,0.75,7,0],
            ['Ventilador',1,70,4,7,0],
            ['Plancha',1,1000,0.5,2,0],
            ['Secador de cabello',1,1200,0.1,4,0],
            ['Licuadora',1,400,0.1,4,0],
            ['Aspiradora',1,400,0.5,1,0],
        ];
        foreach ($rows as [$n,$q,$p,$h,$d,$adj]) {
            Appliance::create(['name'=>$n,'quantity'=>$q,'power_w'=>$p,'hours'=>$h,'days_per_week'=>$d,'is_adjustable'=>(bool)$adj]);
        }
    }
}
