<?php

namespace App\model\gatways\sms_gatways;

interface sms_gatways
{


    public function is_active() ;
    public function config () ;

    public function send_sms($data) ;

    public function set_patern_for_each_part() ;
}