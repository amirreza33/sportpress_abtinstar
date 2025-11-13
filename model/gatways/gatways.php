<?php

namespace App\model\gatways;

use App\model\model;
use App\model\sms_gatways\meli_payamak;
use App\model\sms_gatways\sms_gatway;
use AsInc\Helper;

abstract class gatways extends model  implements gatwayInterface
{


    protected $params = array() ;
    protected $gatways = array() ;

    protected $callback_url = ""   ;
    public $curent_gatway = object ;

    protected $post_type = "as_gatways" ;

    public $persian_name = ""  ;
    public $name = ""  ;
    public $logo= "" ;
    public function add_gatways($class_name){
        $this->gatways[] = new $class_name() ;
    }


   public function get_selected_gatway($gatwayName){
        foreach ($this->gatways as $gatway){

            if($gatway->name == $gatwayName){
                return $gatway ;
            }
        }
        return  false ;
   }

    public function run_gatway( array $data)
    {
        $this->set_params($data);

        // TODO: Implement run_gatway() method.
    }
      public function set_params(array $params)
      {
          foreach ($params as $key=> $value){
              $this->params[$key] = $value ;
          }

      }


      public function verify_gatway($data=array()){

      }

  

    public function get_params()
    {
        // TODO: Implement get_params() method.
    }

    /**
     * @param $request_id this is same with invoice number
     * @return void
     */
    public function after_pay_successfully($request_id)
    {
        update_post_meta($request_id,"paid",1) ;
        update_post_meta($request_id,"status","پرداخت شده در انتظار برنامه")  ;


        $smssent = get_post_meta($request_id,"smssent" ,true) ;
        $sms = new sms_gatway() ;
        $user = \App\model\user::get_instance() ;
        $data = array(
            "textarray" => array($user->get_current_user_display_name()) ,
            "mobile" => $user->get_user_mobile() ,
            "pattern" =>$sms->paterns["after_success_pay_for_customer"] ,
        ) ;
        if($smssent != "done") {
            $sms->send_sms_auto($data);
        }

        $data["pattern"] = $sms->paterns["after_success_pay_for_admin"] ;
        $data["mobile"] = get_option("AS_admin_mobile") ;

        if($smssent != "done") {
            $sms->send_sms_auto($data);
        }


        update_post_meta($request_id,"smssent" , "done") ;
        Helper::redirect(Helper::route("diet-new-step3")."&request_id=$request_id") ;
        exit();
        // TODO: Implement after_pay_successfully() method.
    }
    public function after_pay_not_successfully($request_id,$errorMessage="")
    {
        update_post_meta($request_id,"paid",0) ;
        update_post_meta($request_id,"status",$errorMessage) ;
        echo $errorMessage."<br>" ;

        // TODO: Implement after_pay_not_successfully() method.
    }
}