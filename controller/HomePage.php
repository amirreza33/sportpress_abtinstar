<?php

namespace App\controller;

use App\model\mo_Setting;

class HomePage
{
    public function getHomePageSections()
    {
        $homepage_sections = mo_Setting::$homepage_sections;
        $data = [];

        foreach ($homepage_sections as $section) {
            $key = $section['key'];
            $data[$key]['title']       = get_option("{$key}_title", '');
            $data[$key]['description'] = get_option("{$key}_description", '');
        }

        return $data;
    }

    /**
     * دیتای بنر فروشگاه را از تنظیمات می‌خواند و مقادیر پیش‌فرض را در صورت خالی بودن جایگزین می‌کند.
     */
    public function banner()
    {
        $data['shopLink'] = esc_url(get_option('shop_link'));

        $titleRaw = get_option('shop_banner_title');
        $data['titleRaw'] = !empty($titleRaw) ? $titleRaw : 'بیلیارد مارکت';

        $tagline = get_option('shop_banner_description');
        $data['tagline'] = !empty($tagline) ? $tagline : 'خرید با آرامش، از اولین ضربه تا آخرین برک';

        $eyebrow = get_option('shop_banner_eyebrow');
        $data['eyebrow'] = !empty($eyebrow) ? $eyebrow : 'فروشگاه تخصصی تجهیزات بیلیارد';

        $ctaText = get_option('shop_banner_cta_text');
        $data['ctaText'] = !empty($ctaText) ? $ctaText : 'مشاهده فروشگاه';

        // نکته: تقسیم کلمات باید از مقدار نهایی (بعد از اعمال دیفالت) انجام شود، نه از مقدار خام
        $titleWords = explode(' ', trim($data['titleRaw']));
        $data['lastWord']  = array_pop($titleWords);
        $data['restTitle'] = implode(' ', $titleWords);

        return $data;
    }

}