<?php

namespace App\model\gatways\sms_gatways;

class meli_payamak extends sms_gatway implements sms_gatways
{

    public $config ;

    public function __construct()
    {
        $this->config() ;
    }

    public function config()
    {
        $this->config["username"] = get_option("AS_sms_username") ; //get_options
        $this->config["password"] = get_option("AS_sms_password")  ; //get_options

       //$this->set_patern_for_each_part() ;

    }





    /**
     * @param $gatway
     * @param $data array("pattern")
     * @return void
     */
    public function send_sms($data)
    {

//بدون نیاز به پکیج گیت هاب Procedural PHP نمونه کدهای
            ini_set("soap.wsdl_cache_enabled","0");
            $sms = new \SoapClient("http://api.payamak-panel.com/post/Send.asmx?wsdl",array("encoding"=>"UTF-8"));

           $smsdata = array(
                "username"=>$this->config["username"],
                "password"=>$this->config["password"],
                "text"=>$data["textarray"],
                "to"=>$data["mobile"],
                "bodyId"=>(int)$data['pattern']);

            $send_Result = $sms->SendByBaseNumber($smsdata)->SendByBaseNumberResult;

            return $send_Result ;
        //wp_die($send_Result);
    }



}