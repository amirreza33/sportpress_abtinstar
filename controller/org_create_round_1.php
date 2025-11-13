<?php

namespace App\controller;

use App\model\user;

class org_create_round_1 extends dashboard
{
    public function __construct()
    {
        parent::__construct() ;
        $this->user = user::get_instance() ;
    }

    public function index() {


        $this->render_view("org_create_round_1", array(
            "display_user_name" => $this->user->get_current_user_display_name(),
            "user_avatar" => $this->user->get_avatar_url() ? $this->user->get_avatar_url() : AS_URl_assets . "/avatar.jpg",

            "display_notice" => $this->notice->show_notices_bootrtrap($this->notice),


        ));
    }

}