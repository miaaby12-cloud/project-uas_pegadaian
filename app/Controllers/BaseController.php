<?php

namespace App\Controllers;

use CodeIgniter\Controller;
use CodeIgniter\HTTP\CLIRequest;
use CodeIgniter\HTTP\IncomingRequest;
use CodeIgniter\HTTP\RequestInterface;
use CodeIgniter\HTTP\ResponseInterface;
use Psr\Log\LoggerInterface;

/**
 * BaseController provides a convenient place for loading components
 * and performing functions that are needed by all your controllers.
 *
 * Extend this class in any new controllers:
 * ```
 *     class Home extends BaseController
 * ```
 *
 * For security, be sure to declare any new methods as protected or private.
 */
abstract class BaseController extends Controller
{
    /**
     * Be sure to declare properties for any property fetch you initialized.
     * The creation of dynamic property is deprecated in PHP 8.2.
     */

    // protected $session;

    /**
     * Helper yang otomatis dimuat di semua controller (dan tersedia di view).
     * - form    : old(), csrf_field(), dll.
     * - rupiah  : rupiah() -> format "Rp 1.250.000" (app/Helpers/rupiah_helper.php)
     * - ui      : tombol_hapus() -> form hapus POST + CSRF (app/Helpers/ui_helper.php)
     */
    protected $helpers = ['form', 'rupiah', 'ui'];

    /**
     * @param CLIRequest|IncomingRequest $request
     *
     * @return void
     */
    public function initController(RequestInterface $request, ResponseInterface $response, LoggerInterface $logger)
    {
        // Load here all helpers you want to be available in your controllers that extend BaseController.
        // Caution: Do not put the this below the parent::initController() call below.
        // $this->helpers = ['form', 'url'];

        // Caution: Do not edit this line.
        parent::initController($request, $response, $logger);

        // Preload any models, libraries, etc, here.
        // $this->session = service('session');
    }

    /**
     * Kembali ke halaman form sebelumnya dengan input lama (old()) dan pesan error.
     *
     * @param list<string>|string $errors
     */
    protected function backWithErrors($errors)
    {
        $message = is_array($errors) ? implode(' ', $errors) : (string) $errors;

        return redirect()->back()->withInput()->with('error', $message);
    }
}
