<?php

namespace Tests\App;

use CodeIgniter\Test\CIUnitTestCase;
use CodeIgniter\Test\DatabaseTestTrait;
use CodeIgniter\Test\FeatureTestTrait;
use App\Database\Seeds\UserSeeder;

/**
 * @internal
 */
class AuthTest extends CIUnitTestCase
{
    use DatabaseTestTrait;
    use FeatureTestTrait;

    protected $seed    = UserSeeder::class;
    protected $migrate = true;
    protected $refresh = true;

    public function testLoginSuksesAsAdmin()
    {
        $result = $this->post('/login', [
            'email'    => 'admin@jajanmranggen.com',
            'password' => 'admin123',
        ]);
        $result->assertRedirectTo(site_url('/admin/dashboard'));
    }

    public function testLoginGagalPasswordSalah()
    {
        $result = $this->post('/login', [
            'email'    => 'admin@jajanmranggen.com',
            'password' => 'wrongpassword',
        ]);
        $result->assertSessionHas('error', 'Email atau password salah.');
    }

    public function testContributorTidakBisaAksesAdminRoute()
    {
        $result = $this->withSession([
            'user_id'   => 2,
            'role'      => 'contributor',
            'logged_in' => true,
        ])->get('/admin/dashboard');
        
        $result->assertRedirectTo(site_url('/'));
    }

    public function testGuestTidakBisaAksesDashboard()
    {
        $result = $this->get('/admin/dashboard');
        $result->assertRedirectTo(site_url('/login'));
    }
}
