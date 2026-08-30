<?php

namespace AsService;

class shortCode {

    protected string $shortcode_name;
    protected string $label;
    protected  $callback;

    /**
     * @param string $shortcode_name نام شورت کد و تابع کال بک پیش‌فرض
     * @param string $label توضیح یا برچسب شورت کد (اختیاری)
     * @param callable|null $callback تابع کال بک اجرا کننده شورت کد (اختیاری)
     *
     * @return Shortcode
     */
    public function setup(string $shortcode_name, string $label = '', callable $callback = null) {
        $this->shortcode_name = $shortcode_name;
        $this->label = $label;
        // اگر کال بک پاس داده نشده نام شورت کد به عنوان نام تابع استفاده می‌شود
        $this->callback = $callback ?? [$this, $shortcode_name];

        return $this;
    }

    /**
     * ثبت شورت کد در وردپرس
     */
    public function register_shortcode(): void {
        if (is_callable($this->callback)) {
            add_shortcode($this->shortcode_name, $this->callback);
        } else {
            // اگر تابع کال بک قابل اجرا نبود، یک هشدار در لاگ ثبت می‌کند
            error_log("Shortcode callback for '{$this->shortcode_name}' is not callable.");
        }
    }

    /**
     * ثبت هوک وردپرس برای اجرای متد ثبت شورت کد
     */
    public function register(): void {
        add_action('init', [$this, 'register_shortcode'], 10);
    }

    /**
     * نمونه تابع کال بک با نام شورتکد (برای نمونه)
     * شما می‌توانید توابع دلخواه خود را تعریف کنید یا یک کال بک در setup بفرستید
     *
     * @param array $atts آرایه ویژگی‌های شورت کد
     * @return string خروجی شورت کد
     */
    public function example_shortcode($atts = []): string {
        return "Hello from shortcode '{$this->shortcode_name}'!";
    }

    public function mo_start_test_btn (){
        echo "test" ;
    }

    public function home_shortcode (){
        ob_start();
        include plugin_dir_path(__FILE__) . '../view/shortcodes/home.php';
        return ob_get_clean();
    }
    public function list_of_games_shortcode (){
        ob_start();
        include plugin_dir_path(__FILE__) . '../view/shortcodes/list-of-games.php';
        return ob_get_clean();
    }

    public function player_shortcode()
    {
        ob_start();
        include plugin_dir_path(__FILE__) . '../view/shortcodes/player.php';
        return ob_get_clean();
    }

    public function list_players_shortcode()
    {
        ob_start();
        include plugin_dir_path(__FILE__) . '../view/shortcodes/player-list.php';
        return ob_get_clean();
    }

    public function player_details_shortcode()
    {
        ob_start();
        include plugin_dir_path(__FILE__) . '../view/shortcodes/player-details.php';
        return ob_get_clean();
    }

    public function print_shortcode()
    {
        ob_start();
        include plugin_dir_path(__FILE__) . '../view/shortcodes/print.php';
        return ob_get_clean();
    }

    public function print_page_of_other_matches_shortcode()
    {
        ob_start();
        include plugin_dir_path(__FILE__) . '../view/shortcodes/print-page-of-other-matches.php';
        return ob_get_clean();
    }
    public function main_home_shortcode()
    {
        ob_start();
        include plugin_dir_path(__FILE__) . '../view/shortcodes/mainHome.php';
        return ob_get_clean();
    }

    public function news_shortcode()
    {
        ob_start();
        include plugin_dir_path(__FILE__) . '../view/shortcodes/news.php';
        return ob_get_clean();
    }

    public function news_detail_shortcode()
    {
        ob_start();
        include plugin_dir_path(__FILE__) . '../view/shortcodes/news_detail.php';
        return ob_get_clean();
    }

    public function live_shortcode()
    {
        ob_start();
        include plugin_dir_path(__FILE__) . '../view/shortcodes/live.php';
        return ob_get_clean();
    }
    public function ranking_shortcode()
    {
        ob_start();
        include plugin_dir_path(__FILE__) . '../view/shortcodes/ranking.php';
        return ob_get_clean();
    }
    public function header_shortcode()
    {
        ob_start();
        include plugin_dir_path(__FILE__) . '../view/shortcodes/header.php';
        return ob_get_clean();
    }
    public function footer_shortcode()
    {
        ob_start();
        include plugin_dir_path(__FILE__) . '../view/shortcodes/footer.php';
        return ob_get_clean();
    }
    public function gallery_live_shortcode()
    {
        ob_start();
        include plugin_dir_path(__FILE__) . '../view/shortcodes/gallery_live.php';
        return ob_get_clean();
    }
    public function products_shortcode()
    {
        ob_start();
        include plugin_dir_path(__FILE__) . '../view/shortcodes/products.php';
        return ob_get_clean();
    }

    public function billiard_score_overlay_shortcode()
    {
        ob_start();
        include plugin_dir_path(__FILE__) . '../view/shortcodes/billiard_score_overlay.php';
        return ob_get_clean();
    }

    public function league_table_shortcode()
    {
        ob_start();
        include plugin_dir_path(__FILE__) . '../view/shortcodes/league_table.php';
        return ob_get_clean();
    }

    public function team_shortcode()
    {
        ob_start();
        include plugin_dir_path(__FILE__) . '../view/shortcodes/team.php';
        return ob_get_clean();
    }

}
