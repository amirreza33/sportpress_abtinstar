<?php

namespace AsInc;

use AsInc\Migration\round1MatchesMigration;
use AsInc\Migration\ScoresMigration;
use AsInc\Migration\LoserPoolMigration;
use AsInc\Migration\GameSchedulesMigration;
use AsInc\Migration\SMSMigration;
use AsService\CustomTaxonomy;
use AsService\mo_Role;
use AsService\Shortcode;


class Init {

	public static function boot(): void {

        $option = 'mo_match_title_1_and_title_2';
        if (get_option($option) === false)
        {
            add_option($option, 0);
        }else
        {
            $val = get_option($option);

            if ($val == 0) {
                $posts = get_posts([
                    'post_type'      => 'mo_match',
                    'posts_per_page' => -1,
                    'post_status'    => 'publish',
                ]);
                foreach ($posts as $match) {
                    update_post_meta($match->ID, 'title1', '');
                    update_post_meta($match->ID, 'title2', '');
                }
                update_option($option, 1);

            }
        }


        ( new \AsService\PostType )->setup( 'mo_r_match_user', 'ثبت نام در مسابقه', 'ثبت نام مسابقه',false )
            ->register();

        ( new \AsService\PostType )->setup( 'mo_match', 'مسابقه', 'توضیحات مسابقه',false )
            ->with_taxonomies([
                'gender' => 'جنسیت',               // Slug: gender, Label: جنسیت
                'competition_type' => 'نوع مسابقه', // Slug: competition_type, Label: نوع مسابقه
                // می‌توانید هر تعداد دیگری هم اضافه کنید:
                // 'location' => 'مکان برگزاری',
            ])
            ->register();

        ( new \AsService\PostType )->setup( 'mo_team', 'تیم', 'توضیحات تیم',false )
            ->register();

        ( new \AsService\PostType )->setup( 'mo_game', 'بازی', 'توضیحات بازی',false )
            ->register();

        ( new \AsService\PostType )->setup( 'mo_frame', 'فریم', 'فریم بازی',false )
            ->register();


        round1MatchesMigration::up() ;
        ScoresMigration::up() ;
        LoserPoolMigration::up() ;
        GameSchedulesMigration::up();
        SMSMigration::up();


        /*
       // create short codes
        */

//        ( new \AsService\shortCode() )->setup("mo_start_test_btn","start_test")->register() ;

        ( new \AsService\shortCode() )->setup("home_shortcode","home")->register() ;
        ( new \AsService\shortCode() )->setup("list_of_games_shortcode","list_of_games")->register() ;
        ( new \AsService\shortCode() )->setup("player_shortcode","player")->register() ;
        ( new \AsService\shortCode() )->setup("list_players_shortcode","players_shortcode")->register() ;
        ( new \AsService\shortCode() )->setup("player_details_shortcode","player_details")->register() ;
        ( new \AsService\shortCode() )->setup("print_shortcode","print")->register() ;
        ( new \AsService\shortCode() )->setup("print_page_of_other_matches_shortcode","print-page-of-other-matches")->register() ;

        /*
         * create taxonomies
         */
       // (new \AsService\CustomTaxonomy())->setup("mo_test_part","بخش آزمون",["mo_test"])->register() ;


        /*
         * create role
         */
        ( new mo_Role() )->setup("mo_player","player", [
            'read' => true,   // دسترسی به خواندن سایت
        ])->register() ;
        ( new mo_Role() )->setup("mo_organizer","organizer", [
            'read' => true,   // دسترسی به خواندن سایت
        ])->register() ;

        ( new mo_Role() )->setup("mo_Headmaster","Headmaster", [
            'read' => true,   // دسترسی به خواندن سایت
        ])->register() ;

        ( new mo_Role() )->setup("mo_referee","referee", [
            'read' => true,   // دسترسی به خواندن سایت
        ])->register() ;

        add_action('init', array(__CLASS__, 'register_templates'));

		\AsInc\Router::boot();


    }



    public static function register_templates(): void
    {
        \AsInc\PageTemplateLoader::make()
            ->file('match-list-template.php')
            ->title('Match List Template')
            ->register();

        \AsInc\PageTemplateLoader::make()
            ->file('match-single-template.php')
            ->title('Match Single Template')
            ->register();

        \AsInc\PageTemplateLoader::make()
            ->file('player-list-template.php')
            ->title('Player List Template')
            ->register();

        \AsInc\PageTemplateLoader::make()
            ->file('player-single-template.php')
            ->title('Player Single Template')
            ->register();
    }


}
