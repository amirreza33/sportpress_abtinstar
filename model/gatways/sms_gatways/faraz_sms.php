<?php

namespace App\model\sms_gatways;

class faraz_sms extends sms_gatway implements sms_gatways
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
        $this->config["number_of_sms"] = get_option("number_of_sms")  ; //get_options

       //$this->set_patern_for_each_part() ;

    }





    /**
     * @param $gatway
     * @param $data array("pattern")
     * @return void
     */
    public function send_sms($data)
    {
        $username = $this->config["username"] ;
        $password =  $this->config["password"] ;
        $from =  $this->config["number_of_sms"] ;

        $pattern_code = $data["pattern"] ;

        $to = array($data["mobile"]);
        $input_data = $data["textarrayfaraz"];
        $url = "https://ippanel.com/patterns/pattern?username=" . $username . "&password=" . urlencode($password) . "&from=$from&to=" . json_encode($to) . "&input_data=" . urlencode(json_encode($input_data)) . "&pattern_code=$pattern_code";
        $handler = curl_init($url);
        curl_setopt($handler, CURLOPT_CUSTOMREQUEST, "POST");
        curl_setopt($handler, CURLOPT_POSTFIELDS, $input_data);
        curl_setopt($handler, CURLOPT_RETURNTRANSFER, true);
        $response = curl_exec($handler);


            $send_Result = $response  ;

        //wp_die($send_Result);

    }



}