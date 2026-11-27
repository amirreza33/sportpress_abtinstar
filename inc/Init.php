<?php

namespace AsInc;

use AsInc\Migration\round1MatchesMigration;
use AsInc\Migration\ScoresMigration;
use AsInc\Migration\LoserPoolMigration;
use AsInc\Migration\GameSchedulesMigration;
use AsInc\Migration\SMSMigration;
use AsInc\Migration\LeagueMigration;
use AsService\mo_Role;
use AsInc\Lineup;
use AsInc\TeamPlayersAdminAssets;
use AsInc\Migration\EliminationBracketStateMigration;



class Init {

    public static function boot(): void {


        Lineup::register_hooks();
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

        /*
         * create taxonomies
         */
        // (new \AsService\CustomTaxonomy())->setup("mo_test_part","بخش آزمون",["mo_test"])->register() ;
//        (new \AsService\CustomTaxonomy())->setup("mo_category_news","دسته بندی اخبار",["mo_category_news"])->register();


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


        ( new \AsService\PostType )->setup( 'mo_lineup', 'لاین آپ', 'ترکیب بازیکنان هر تیم', false )
            ->with_meta_fields([
                'match_id' => [
                    'label'               => 'مسابقه',
                    'type'                => 'post_select',
                    'post_type'           => 'mo_match',
                    'show_in_quick_edit'  => false,
                    'context'             => 'normal',
                ],
                'game_id' => [
                    'label'               => 'بازی',
                    'type'                => 'post_select',
                    'post_type'           => 'mo_game',
                    'show_in_quick_edit'  => false,
                    'context'             => 'normal',
                ],
                'frame_id' => [                                          // 🆕 جدید
                    'label'               => 'فریم',
                    'type'                => 'post_select',
                    'post_type'           => 'mo_frame',
                    'show_in_quick_edit'  => false,
                    'context'             => 'normal',
                ],
                'team_id' => [
                    'label'               => 'تیم',
                    'type'                => 'post_select',
                    'post_type'           => 'mo_team',
                    'show_in_quick_edit'  => false,
                    'context'             => 'normal',
                ],
                'player_user_id' => [
                    'label'               => 'بازیکن',
                    'type'                => 'ajax_user_select',
                    'depends_on'          => 'match_id',
                    'ajax_action'         => 'mo_get_match_players',
                    'show_in_quick_edit'  => false,
                    'context'             => 'normal',
                ],
            ])
            ->with_supports([ 'custom-fields' ])
            ->register();

        ( new \AsService\PostType )->setup( 'mo_game', 'بازی', 'توضیحات بازی',false )
            ->with_meta_fields([
                'link_aparat' => [
                    'label' => '  کد iframe آپارات برای نمایش لایو بازی',
                    'type'  => 'textarea',
                    'show_in_quick_edit' => false, // این خط باعث می‌شود در ویرایش سریع نمایش داده شود
                    'context' => 'normal'
                ]
            ])
            ->register();

        ( new \AsService\PostType )->setup( 'mo_frame', 'فریم', 'فریم بازی',false )
            ->register();


        ( new \AsService\PostType )->setup( 'mo_news', 'خبر', 'خبر',false )
            ->with_taxonomies([
                'mo_news_category' => 'دسته بندی اخبار',               // Slug: gender, Label: جنسیت
            ])
            ->with_default_terms([
                'mo_news_category' => [
                    'عمومی',
                    'بازیکن',
                    'تورنومنت',
                    'قوانین و مقررات'
                ],
            ])
            ->with_meta_fields([
                // اینجا فیلد "نمایش در صفحه اصلی" را اضافه می‌کنیم
                'show_on_home' => [
                    'label' => 'نمایش در صفحه اصلی؟',
                    'type'  => 'checkbox',
                    'show_in_quick_edit' => true, // این خط باعث می‌شود در ویرایش سریع نمایش داده شود
                    'context' => 'side'
                ],
                'show_in_featured_news' => [
                    'label' => 'نمایش در خبر های ویژه؟',
                    'type'  => 'checkbox',
                    'show_in_quick_edit' => true, // این خط باعث می‌شود در ویرایش سریع نمایش داده شود
                    'context' => 'side'
                ],
                'link_aparat' => [
                    'label' => 'کد iframe آپارات',
                    'type'  => 'textarea',
                    'show_in_quick_edit' => false, // این خط باعث می‌شود در ویرایش سریع نمایش داده شود
                    'context' => 'normal'
                ]
            ])
            ->register();

        ( new \AsService\PostType )->setup( 'mo_products', 'محصولات', 'محصولات',false )
            ->with_meta_fields([
                'show_on_home' => [
                    'label' => 'نمایش در صفحه اصلی؟',
                    'type'  => 'checkbox',
                    'show_in_quick_edit' => true, // این خط باعث می‌شود در ویرایش سریع نمایش داده شود
                    'context' => 'side'
                ],
                // اینجا فیلد "نمایش در صفحه اصلی" را اضافه می‌کنیم
                'url' => [
                    'label' => 'آدرس محصول در سایت اصلی',
                    'type'  => 'text',
                    'show_in_quick_edit' => false, // این خط باعث می‌شود در ویرایش سریع نمایش داده شود
                    'context' => 'normal'
                ],
                'short_description' => [
                    'label' => 'توضیح مختصصر در مورد محصول',
                    'type'  => 'text',
                    'show_in_quick_edit' => false, // این خط باعث می‌شود در ویرایش سریع نمایش داده شود
                    'context' => 'normal'
                ],
                'price' => [
                    'label' => 'قیمت محصول(تومان)',
                    'type'  => 'number',
                    'show_in_quick_edit' => true, // این خط باعث می‌شود در ویرایش سریع نمایش داده شود
                    'context' => 'normal'
                ],
                'discount' => [
                    'label' => 'تخفیف محصول(درصد)',
                    'type'  => 'number',
                    'show_in_quick_edit' => true, // این خط باعث می‌شود در ویرایش سریع نمایش داده شود
                    'context' => 'normal'
                ],
            ])
            ->register();


        ( new \AsService\PostType )->setup( 'mo_video', 'ویدئو', 'ویدئو',false )
            ->register();

        new TeamPlayersMetaBox() ;
        new \AsInc\TeamPlayersAdminAssets();


        round1MatchesMigration::up() ;
        ScoresMigration::up() ;
        LoserPoolMigration::up() ;
        GameSchedulesMigration::up();
        SMSMigration::up();
        LeagueMigration::up();
        EliminationBracketStateMigration::up(); // 👈 این خط را اضافه کنید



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
        ( new \AsService\shortCode() )->setup("main_home_shortcode","main_home")->register() ;
        ( new \AsService\shortCode() )->setup("news_shortcode","news")->register() ;
        ( new \AsService\shortCode() )->setup("news_detail_shortcode","news_detail")->register();
        ( new \AsService\shortCode() )->setup("live_shortcode","live")->register();
        ( new \AsService\shortCode() )->setup("ranking_shortcode","ranking")->register();
        ( new \AsService\shortCode() )->setup("header_shortcode","header")->register();
        ( new \AsService\shortCode() )->setup("footer_shortcode","footer")->register();
        ( new \AsService\shortCode() )->setup("gallery_live_shortcode","gallery_live")->register();
        ( new \AsService\shortCode() )->setup("products_shortcode","products")->register();
        ( new \AsService\shortCode() )->setup("billiard_score_overlay_shortcode","billiard_score_overlay")->register();

        ( new \AsService\shortCode() )->setup("league_table_shortcode","league_table")->register();

        ( new \AsService\shortCode() )->setup("team_shortcode","team")->register();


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
