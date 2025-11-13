<?php

namespace App\model\gatways;

use App\model\model;

interface gatwayInterface
{


    public function set_gatway_name(string $name) ;
    public function set_params(array $params) ;

    public function run_gatway(array $data) ;

    /**
     * @param $request_id its same with invoice number
     * @return mixed
     */
    public function after_pay_successfully($request_id) ;
    /**
     * @param $request_id its same with invoice number
     * @return mixed
     */
    public function after_pay_not_successfully($request_id)  ;

    public function get_params() ;


}