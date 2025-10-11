<?php

namespace App\Controllers;

use App\Repositories\MenuRepository;
use App\Repositories\SettingRepository;
use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * Class BaseController
 *
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 * Extend this class in any new controllers:
 *     class Home extends BaseController
 *
 * For security be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Instance of the main Request object.
     *
     * @var CLIRequest|IncomingRequest
     */
    protected $request;

    /**
     * An array of helpers to be loaded automatically upon
     * class instantiation. These helpers will be available
     * to all other controllers that extend BaseController.
     *
     * @var list<string>
     */
    protected $helpers = [];

    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */
    // protected $session;

    /**
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Do Not Edit This Line
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.

        // E.g.: $this->session = service('session');
        // GLOBAL untuk semua view (Blade)

        // $user = Auth::user();
        // $totalDay = \Carbon\Carbon::parse($user->last_password_change ?? null)->diffInDays(now()) ?? 0;
        $totalDay = 0;
        $share['_total_day_password'] = $totalDay;
        // $share['_]uer'=> $user;

        // default value
        $share['_logo_url']                         = asset('assets/images/logo.png');
        $share['_company_name']                     = "CV AnamTechno";
        $share['_is_forgot_password_send_to_email'] = false;
        $share['_is_login_must_verified']           = false;
        $share['_is_active_register_page']          = false;
        $share['_is_login_with_google']             = false;
        $share['_is_login_with_facebook']           = false;
        $share['_is_login_with_twitter']            = false;
        $share['_is_login_with_github']             = false;
        $share['_meta_description']                 = 'Meta Description';
        $share['_meta_keywords']                    = "stisla, laravel 8 template, bootstrap 4";
        $share['_meta_author']                      = "Hairul Anam";
        $share['_skin']                             = "style";
        $share['_stisla_bg_login']                  = asset('stisla/assets/img/unsplash/eberhard-grossgasteiger-1207565-unsplash.jpg');
        $share['_city']                             = "Jember";
        $share['_country']                          = "Indonesia";
        $share['_stisla_bg_home']                   = asset('stisla/assets/img/unsplash/andre-benz-1214056-unsplash.jpg');
        $share['_app_description']                  = "Ini hanyalah sistem biasa";
        $share['_stisla_sidebar_mini']              = "0";

        $share['isYajra'] = false;
        $share['isAjax'] = false;
        $share['isAjaxYajra'] = false;


        $settings = SettingRepository::settings();

        // session($settings);
        foreach ($settings as $key => $value) {
            $share[$key] = $value;
            $share['_' . $key] = $value;
        }
        // $menus = $this->menuRepository->getMenus();
        $menus = (new MenuRepository)->getMenus();
        $share['_sidebar_menus'] = $menus;

        $share['_my_notifications'] = (new \App\Repositories\NotificationRepository)->myUnReadNotif(20);
        $share['_app_is_demo'] = config('app.is_demo');

        blade()->shares($share);
    }
}
