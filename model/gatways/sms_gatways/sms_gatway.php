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
        return $sms->send_sms($data);
    }



    public function set_patern_for_each_part()
    {
        $this->paterns = $this->getTemplatesID();
    }

    public function getTemplatesID()
    {
        return array(
            "after-player-rejected"                    => get_option('after-player-rejected'),
            "after-player-rejected-status"             => get_option('after-player-rejected-status'),
            "after-player-approval"                    => get_option('after-player-approval'),
            "after-game-time-is-set"                   => get_option('after-game-time-is-set'),
            "loser-appreciation-sms"                   => get_option('loser-appreciation-sms'),
            "next-game-time"                           => get_option('next-game-time'),
            "prepare-congrats-round16-onwards"         => get_option('prepare-congrats-round16-onwards'),
            "edit-game-time"                           => get_option('edit-game-time'),
            "successful-registration"                  => get_option('successful-registration'),
            "change-rank"                              => get_option('change-rank'),
            "successful-registration-in-site"          => get_option('successful-registration-in-site')
        );
    }

}