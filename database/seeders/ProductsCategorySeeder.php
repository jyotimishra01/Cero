<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use function Ramsey\Uuid\v1;

class ProductsCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $data = [
            [ 
               
                'product_desc' => 'Energy Management Products',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                
                'product_desc' => 'Water Management Products',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
              
                'product_desc' => 'Renewable Energy Products',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                
                'product_desc' => 'Environmental Monitoring Products',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
              
                'product_desc' => 'Building Automation and Control',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
               
                'product_desc' => 'Waste Management and Recycling Products',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
               
                'product_desc' => 'Transportation and Mobility Products',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                
                'product_desc' => 'Monitoring and Data Analytics Products',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
               
                'product_desc' => 'Green Building and Insulation Products',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                
                'product_desc' => 'Sustainable Mobility Products',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
               
                'product_desc' => 'Sustainable Agriculture Products',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
              
                'product_desc' => 'Renewable Energy Storage Products',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
             
                'product_desc' => 'Carbon Emissions Reduction Products',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                
                'product_desc' => 'Circular Economy Products',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                
                'product_desc' => 'Sustainable Landscaping Products',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
               
                'product_desc' => 'Smart Home and IoT Devices',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                
                'product_desc' => 'Renewable Energy System Components',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
             
                'product_desc' => 'Eco-Friendly Consumer Products',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
             
                'product_desc' => 'Circular Water Management Products',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
               
                'product_desc' => 'Smart Waste Management Products',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
           
                'product_desc' => 'Sustainable Mobility Infrastructure',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
              
                'product_desc' => 'Green Certification and Labeling',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
              
                'product_desc' => 'Carbon Footprint Tracking and Reporting',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
             
                'product_desc' => 'Renewable Energy Financing Products',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
              
                'product_desc' => 'Climate-Resilient Building Materials',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
             
                'product_desc' => 'Biodegradable and Compostable Products',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
              
                'product_desc' => 'Sustainable Clothing and Textiles',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
             
                'product_desc' => 'Green Roofs and Living Walls',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
               
                'product_desc' => 'Sustainable Cleaning and Hygiene Products',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
               
                'product_desc' => 'Urban and Vertical Farming Equipment',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
               
                'product_desc' => 'Renewable Energy Storage Components',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
               
                'product_desc' => 'Water-efficient Appliances',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
              
                'product_desc' => 'Renewable Energy Project Development Tools',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
               
                'product_desc' => 'Sustainable Packaging Machinery',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
               
                'product_desc' => 'Eco-Friendly Furniture and Furnishings',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
              
                'product_desc' => 'Renewable Energy Testing and Certification',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                
                'product_desc' => 'Sustainable Tourism Booking Platforms',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                
                'product_desc' => 'Urban Planning and Design Software',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                
                'product_desc' => 'Biogas Generation Equipment',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
               
                'product_desc' => 'Sustainable Event Supplies',
                'parent_id' => 0, 
                'status' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        
        ];
        foreach ($data  as $category) {
            DB::table('products_category')->insertOrIgnore($category);
        }
    }
}
