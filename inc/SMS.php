<?php

namespace App\inc;

use App\inc\Repository\OptionRepository;
use App\model\gatways\sms_gatways\sms_gatway;
use App\model\mo_automatic_match_time;
use App\model\rankingModel;

class SMS
{
    public function is_template_id_empty($templateID) {

        $res = true ;

         if(is_array($templateID) AND $templateID["status"] == 0){
             $res = true ;
         }
        if(is_array($templateID) AND $templateID["status"] == 1){
            $res = false ;
        }
        return $res ;
    }

    public function changeRank($match_id,$loser_id,$winner_id,$game_id)
    {
      //  var_dump("this is in change rank");
        $templateID = get_option('change-rank') ?? '';

        if (!$this->is_template_id_empty($templateID))
        {
            //var_dump("this is in change rank if template id defined");
            $model = new rankingModel();
            $result = $model->get_rankings($match_id,'all',512);
            foreach ($result as $key=>$item)
            {
                $array = [
                    'match_id' => [
                        'value' =>$match_id,
                        'order' => 1
                    ],
                    'player'   =>[
                        'value' =>  $item['player_id'],
                        'order' => 0
                    ],
                    'rank'      => [
                        'value' => $item['rank'],
                        'order' => 3
                    ],
                    'prev_rank' => [
                        'value' => (int)$item['prev_rank'],
                        'order' => 2
                    ],
                ];
                $this->sendSMS($array,$templateID);
            }
        }
    }

    public function successfulRegistrationInSite($user)
    {
        $templateID = get_option('successful-registration-in-site') ?? '';
        if (!$this->is_template_id_empty($templateID))
        {
            $array = [
                'player_id'   =>[
                    'value' =>  $user,
                    'order' => 0
                ],
            ];
            $this->sendSMS($array,$templateID);
        }
    }

    public function afterPlayerApproval($action,$match_id,$player)
    {
       // var_dump("this is afther player aproval");
        $templateID = '';

        $array = [
            'match_id' => [
                'value' =>$match_id,
                'order' => 1
            ],
            'player'   =>[
                'value' =>  $player,
                'order' => 0
            ],
        ];
        if($action == 'accept') $templateID = get_option('after-player-approval') ?? '';

        else if($action == 'reject') $templateID = get_option('after-player-rejected') ?? '';

        if (!$this->is_template_id_empty($templateID)) $this->sendSMS($array,$templateID);
    }
    public function editGameTime($data)
    {
       // var_dump("this is afther edit game time");
        $templateID = get_option('edit-game-time') ?? '';

        if ($data['player_1'] != 0)
        {
            $array = [
                'player'   =>[
                    'value' =>  $data['player_1'],
                    'order' => 0
                ],
                'match_id' => [
                    'value' => $data['match_id'],
                    'order' => 1
                ],
                'round_number' => [
                    'value' => $data['round_number'],
                    'order' => 2
                ],
                'position' => [
                    'value' =>  $data['player_1_position'],
                    'order' => 3
                ],
                'time'     => [
                    'value' => $data['start_date'],
                    'order' => 4
                ]
            ];
            if (!$this->is_template_id_empty($templateID)) $this->sendSMS($array,$templateID);
        }

        if ($data['player_2'] != 0)
        {
            $array = [
                'match_id' => [
                    'value' => $data['match_id'],
                    'order' => 1
                ],
                'position' => [
                    'value' =>  $data['player_2_position'],
                    'order' => 3
                ],
                'round_number' => [
                    'value' => $data['round_number'],
                    'order' => 2
                ],
                'player'   =>[
                    'value' =>  $data['player_2'],
                    'order' => 0
                ],
                'time'     => [
                    'value' => $data['start_date'],
                    'order' => 4
                ]
            ];
            if (!$this->is_template_id_empty($templateID)) $this->sendSMS($array,$templateID);
        }
    }
    public function afterGameTimeIsSet($data)
    {
       // var_dump("this is afther time is set");
        $templateID = get_option('after-game-time-is-set') ?? '';

        if ($data['player_1'] != 0)
        {
            $array = [
                'match_id' => [
                    'value' => $data['match_id'],
                    'order' => 1
                ],
                'player'   =>[
                    'value' =>  $data['player_1'],
                    'order' => 0
                ],
                'time'     => [
                    'value' => $data['start_date'],
                    'order' => 2
                ]
            ];
            if (!$this->is_template_id_empty($templateID)) $this->sendSMS($array,$templateID);
        }

        if ($data['player_2'] != 0)
        {
            $array = [
                'match_id' => [
                    'value' => $data['match_id'],
                    'order' => 1
                ],
                'player'   =>[
                    'value' =>  $data['player_2'],
                    'order' => 0
                ],
                'time'     => [
                    'value' => $data['start_date'],
                    'order' => 2
                ]
            ];
            if (!$this->is_template_id_empty($templateID)) $this->sendSMS($array,$templateID);
        }
    }

    public function congratulationsWinningMatch($winner_id,$match_id)
    {
        $templateID = get_option('congratulations-winning-match') ?? '';

        if (!$this->is_template_id_empty($templateID)) {
            $array = [
                'player' => [
                    'value' => $winner_id,
                    'order' => 0
                ],
                'match_id' => [
                    'value' => $match_id,
                    'order' => 1
                ]
            ];

            if (!$this->is_template_id_empty($templateID)) $this->sendSMS($array, $templateID);
        }
    }
    public function prepareNextGameSMS($filter,$winner_id,$match_id)
    {
        //var_dump("this is prepare to next game");

        $templateID = get_option('next-game-time') ?? '';

        if (!$this->is_template_id_empty($templateID))
        {

            $model = new mo_automatic_match_time();
            $result = $model->getAllWithTimestamp($match_id,$filter);
            if (!empty($result))
            {
                $result = $result[0];
                $time   = $result['start_date'];

                $array = [
                    'player'   =>[
                        'value' =>  $winner_id,
                        'order' => 0
                    ],
                    'time'     => [
                        'value' => $time,
                        'order' => 1
                    ]
                ];

                if (!$this->is_template_id_empty($templateID)) $this->sendSMS($array,$templateID);
            }

        }
    }

    public function prepareLoserAppreciationSMS($loser_id,$match_id)
    {
        //var_dump("this is prepare loser appreciation");
        $templateID = get_option('loser-appreciation-sms') ?? '';

        if (!$this->is_template_id_empty($templateID))
        {
            $array = [
                'match_id' => [
                    'value' => $match_id,
                    'order' => 1
                ],
                'player'   =>[
                    'value' =>  $loser_id,
                    'order' => 0
                ],
            ];

            if (!$this->is_template_id_empty($templateID)) $this->sendSMS($array,$templateID);

        }
    }

    public function prepareCongratsRound16Onwards($match_id,$nextRoundNumber,$winner_id,$is_final_round = false,$table_type='winner')
    {
        //var_dump("this is  1/16 congorats");
        if ($is_final_round)
        {
            $isStep16 = 1;
        }else
        {
            $isStep16  = $this->isStep16($match_id,$nextRoundNumber,$table_type);
        }

       if ($isStep16 <= 16)
       {
           if ($isStep16 == 16) $text = 'یک شانزدهم';
           if ($isStep16 == 8) $text = 'یک هشتم';
           if ($isStep16 == 4) $text = 'یک چهارم';
           if ($isStep16 == 2) $text = 'نیمه نهایی';
           if ($isStep16 == 1) $text = 'فینال';
           $templateID = get_option('prepare-congrats-round16-onwards') ?? '';
           $array = [

               'player'   =>[
                   'value' =>  $winner_id,
                   'order' => 0
               ],
               'step'    => [
                   'value' => $text,
                   'order' => 1
               ],
               'match_id' => [
                   'value' => $match_id,
                   'order' => 2
               ]
           ];


           if (!$this->is_template_id_empty($templateID)){

               $res = $this->sendSMS($array,$templateID);

           }
       }

    }

    public function successfulRegistration($match_id,$player)
    {
        $templateID = get_option('successful-registration') ?? '';

        $array = [
            'match_id' => [
                'value' => $match_id,
                'order' => 1
            ],
            'player_id'   =>[
                'value' =>  $player,
                'order' => 0
            ],
        ];
        if (!$this->is_template_id_empty($templateID)) $this->sendSMS($array,$templateID);
    }

    public function isStep16($matchId,$nextRoundNumber,$type='winner')
    {
        global $wpdb;
        $table = $wpdb->prefix . 'round1_matches';

        // شمارش تعداد ردیف‌های راند اول (round_number = 1)
        $firstRoundCount = $wpdb->get_var($wpdb->prepare(
            "SELECT COUNT(*) FROM $table WHERE match_id = %d AND round_number = 1 AND table_type = %s",
            [$matchId,$type]
        ));
        if (!$firstRoundCount || $firstRoundCount < 1) {
            return 0; // اگر داده‌ای وجود ندارد، 0 برگردان
        }

        $count = (int)$firstRoundCount;
        $rounds = 1;

//        // حلقه برای محاسبه تعداد راند‌ها تا رسیدن به 1
        while ($count > 1 && $rounds != $nextRoundNumber) {
            $rounds++;
            $count = (int)ceil($count / 2);
        }
        return $count ;
    }
    public function sendSMS(array $info,$templateID = 1)
    {


        $textarray = [];
        $user_mobile = '';
        $player = '';
        $step = '';
        $matchName = '';
        $time = '';
        $round_number = '';
        $position = '';
        $prev_rank = '';
        $rank = '';
        if (isset($info['player']))
        {//in posts
            $user_id = get_post_meta((int) $info['player']['value'], 'user_id', true);
            $user    = get_user_by('ID', $user_id);
            $user_mobile = get_user_meta($user_id, 'user_mobile', true);
            $name = $user->display_name;
//            $textarray[] = $name;
            $player = $name;
        }
        if (isset($info['player_id']))
        {//in users
            $user        = get_user_by('ID', $info['player_id']['value']);
            $user_mobile = get_user_meta($info['player_id']['value'], 'user_mobile', true);
            $name = $user->display_name;
//            $textarray[] = $name;
            $player = $name;
        }

        if (isset($info['step']))
        {
            $step = $info['step']['value'];
//            $textarray[] = $step;
            $step = $step;
        }

        if (isset($info['match_id']))
        {
            $post = get_post($info['match_id']['value']);
            if ($post && $post->post_type === 'mo_match')
            {
//                $textarray[] = $post->post_title;
                $matchName = $post->post_title;
            }
        }
        if (isset($info['time']))
        {
//            $textarray[] = jdate('Y/m/d H:i:s',$info['time']['value']);
            $time = jdate('Y/m/d H:i:s',$info['time']['value']);
        }

        if (isset($info['round_number']))
        {
//            $textarray[] = $info['round_number']['value'];
            $round_number = $info['round_number']['value'];
        }
        if (isset($info['position']))
        {
//            $textarray[] = $info['position']['value'];
            $position = $info['position']['value'];
        }
        if (isset($info['prev_rank']))
        {
//            $textarray[] = $info['prev_rank']['value'];
            $prev_rank = $info['prev_rank']['value'];
        }
        if (isset($info['rank']))
        {
//            $textarray[] = $info['rank']['value'];
            $rank = $info['rank']['value'];
        }

        if (get_option('change-rank') == $templateID)
        {
            $textarray = [];
            $textarray[] = $name;
            $textarray[] = $matchName;
            $textarray[] = $prev_rank;
            $textarray[] = $rank;
        }
        if (get_option('after-player-approval') == $templateID || get_option('after-player-rejected') == $templateID)
        {
            $textarray = [];
            $textarray[] = $name;
            $textarray[] = $matchName;
        }
        if (get_option('edit-game-time') == $templateID)
        {
            $textarray = [];
            $textarray[] = $name;
            $textarray[] = $matchName;
            $textarray[] = $round_number;
            $textarray[] = $position;
            $textarray[] = $time;
        }
        if (get_option('after-game-time-is-set') == $templateID)
        {

            $textarray = [];
            $textarray[] = $name;
            $textarray[] = $matchName;
            $textarray[] = $time;
        }
        if (get_option('congratulations-winning-match') == $templateID)
        {
            $textarray = [];
            $textarray[] = $name;
            $textarray[] = $matchName;
        }
        if(get_option('next-game-time') == $templateID)
        {
            $textarray = [];
            $textarray[] = $name;
            $textarray[] = $matchName;
            $textarray[] = $time;
        }
        if (get_option('loser-appreciation-sms') == $templateID)
        {
            $textarray = [];
            $textarray[] = $name;
            $textarray[] = $matchName;
        }
        if (get_option('prepare-congrats-round16-onwards') == $templateID)
        {
            $textarray = [];
            $textarray[] = $name;
            $textarray[] = $step;
            $textarray[] = $matchName;
        }
        if (get_option('successful-registration') == $templateID)
        {
           $textarray = [];
           $textarray[] = $name;
           $textarray[] = $matchName;
        }
        if (get_option('successful-registration-in-site') == $templateID)
        {
            $textarray   = [];
            $textarray[] = $name;
        }
        $cls = new sms_gatway();

        $data = [
            'mobile' => $user_mobile,
            'pattern' => $templateID["value"], // templateId ملی پیامک
            'textarray' => $textarray
        ];

        $this->insert($data);


            $res = $cls->send_sms_auto($data);

            return $res ;
    }
    public function insert($data)
    {
        global $wpdb;

        $table = $wpdb->prefix . 'sms_templates';

        $data = [
            'template_id' => $data['pattern'],
            'send_to'          => $data['mobile'],
            'username'    => get_option("AS_sms_username"),
            'params'      => json_encode($data['textarray']),
            'created_at'  => time(),
        ];

        $wpdb->insert($table, $data);
    }
}