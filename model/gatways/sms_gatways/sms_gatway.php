<?php

namespace App\model\gatways\sms_gatways;

use App\model\gatways\gatwayInterface;

class sms_gatway
{
    public $paterns ;

    public function __construct()
    {
        $this->set_patern_for_each_part() ;
    }

    public function is_active()
    {
       $active = get_option("AS_sms_active_gatway") ;
       if($active == "meli_payamak"){
           return "meli_payamak" ;
       }
       if($active == "faraz_sms"){
           return "faraz_sms" ;
       }
        return "meli_payamak" ; // the name of the class
    }
    public function config () {}

     public function send_sms($data){}

    public function send_sms_auto($data){
        $active_sms_gatway = $this->is_active() ;
        $classname = "\\App\\model\\gatways\\sms_gatways\\".$active_sms_gatway ;
        $sms = new $classname ; // this is must be sms and get automatic active gatway
        $sms->send_sms($data);
    }

    public function set_patern_for_each_part()
    {
        $this->paterns = array(
            "send_ticket_replay" => get_option("send_ticket_replay"),  // one param name of the customer
            "get_new_ticket" => get_option("get_new_ticket"),
            "after_success_pay_for_customer" => get_option("after_success_pay_for_customer"),
            "after_success_pay_for_admin" => get_option("after_success_pay_for_admin"),
            "after_upload_plan" => get_option("after_upload_plan"),
        );
    }

}