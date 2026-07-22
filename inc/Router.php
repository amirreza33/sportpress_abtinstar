<?php

namespace AsInc;

use App\controller\add_ticket;
use App\controller\callback_gatway;
use App\controller\home;
use App\controller\org_compelete_game_data;
use App\controller\org_create_round_1;
use App\controller\org_display_games;
use App\controller\org_elimination_table;
use App\controller\orgDisPlayer;
use App\controller\payment;
use App\controller\playerHome;
use App\controller\referee_display_match;
use App\controller\rfe_compelete_game_data;
use App\controller\rfe_display_frames;
use App\controller\rfe_display_games;
use App\controller\rfe_display_games_judge;
use App\controller\rfe_judge_game_board;
use App\controller\template;

class Router {

    protected string $query_name = 'mehr_panel_param';

    protected array $routes = [
        'login' => [\App\controller\LoginController::class, 'index'],
        'register' => [\App\controller\RegisterController::class, 'index'],
        'compeletion' => [\App\controller\compeletionOfInformation::class, 'index'],
        'addMatch' => [\App\controller\addMatch::class, 'index'],
        'stream'   => [\App\controller\StreamController::class, 'index'],
        'automatic_match_time' => [\App\controller\automatic_match_time::class, 'index'],
        'register_round1_with_excel' => [\App\controller\org_create_round_1::class, 'get_excel_data_callback'],

        'home' => [home::class, 'index'],
        'playerHome' => [playerHome::class, 'index'],
        'payment' => [payment::class, 'index'],
        'callback-gatway' => [callback_gatway::class, 'index'],

        'home_organizer' => [home::class, 'index'],
        'org_dis_player' => [orgDisPlayer::class, 'index'],
        'org_elimination_table' => [org_elimination_table::class, 'index'],
        'org_create_round_1' => [org_elimination_table::class, 'index_create_table'],
        'org_display_games' => [org_display_games::class, 'index'],
        'org_compelete_game_data' => [org_compelete_game_data::class, 'index'],




        'referee_display_match' => [referee_display_match::class, 'index'], // this is for head referee
        'rfe_display_games' => [rfe_display_games::class, 'index'],
        'rfe_compelete_game_data' => [rfe_compelete_game_data::class, 'index'],
        'rfe_display_games_judge' => [rfe_display_games_judge::class, 'index'],
        'rfe_display_frames' => [rfe_display_frames::class, 'index'],
        'rfe_judge_game_board' => [rfe_judge_game_board::class, 'index'],
        'exit',
    ];

    public static function boot(): void {
        $self = new self();

        add_action('init', [$self, 'custom_panel_rewrite_rule']);
        add_filter('query_vars', [$self, 'query_param_whitelist']);
        add_action('template_redirect', [$self, 'route_handler']);
    }

    public function custom_panel_rewrite_rule(): void {
        add_rewrite_rule('^panel/([^/]+)/?', 'index.php?' . $this->query_name . '=$matches[1]', 'top');
    }

    public function query_param_whitelist($query_vars) {
        $query_vars[] = $this->query_name;
        return $query_vars;
    }

    function route_handler(): void {
        global $wp_query;

        if (isset($wp_query->query_vars[$this->query_name])) {
            $route = $wp_query->query_vars[$this->query_name];
        }

        if (isset($route)) {
            // Redirect to the 404-page if route is not defined
            if (!in_array($route, array_keys($this->routes))) {
                wp_redirect(home_url('/404')); // You can change '/404' to the actual URL of your 404 page.
                exit;
            }

            // Extract the controller and method
            $routeInfo = $this->routes[$route];
            $controller = new $routeInfo[0]();
            $method = $routeInfo[1];

            // Check if there are additional arguments
            $args = array_slice($routeInfo, 2); // Get any additional arguments

            // Use Reflection to invoke the method with arguments
            $controllerMethod = new \ReflectionMethod($routeInfo[0], $method);
            $controllerMethod->invokeArgs($controller, $args); // Pass the arguments to the method

            exit;
        }
    }
}
