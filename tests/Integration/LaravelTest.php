<?php

use Orchestra\Testbench\TestCase;
use Illuminate\Support\Facades\Validator;
use Aozisik\LaravelTurkiye\Rules\TrIbanRule;
use Aozisik\LaravelTurkiye\Rules\TcKimlikNoRule;
use Aozisik\LaravelTurkiye\Rules\VergiKimlikNoRule;
use Aozisik\LaravelTurkiye\Providers\TurkiyeServiceProvider;

class LaravelTest extends TestCase
{
    protected function getPackageProviders($app)
    {
        return [TurkiyeServiceProvider::class];
    }

    public function test_it_registers_tckn_rule()
    {
        $this->assertFalse(Validator::make(['tckn' => '1'], ['tckn' => new TcKimlikNoRule])->passes());
        $this->assertFalse(Validator::make(['tckn' => '1'], ['tckn' => 'tckn'])->passes());
        $this->assertTrue(Validator::make(['tckn' => '10000000146'], ['tckn' => new TcKimlikNoRule])->passes());
        $this->assertTrue(Validator::make(['tckn' => '10000000146'], ['tckn' => 'tckn'])->passes());
    }

    public function test_it_registers_vkn_rule()
    {
        $this->assertFalse(Validator::make(['vkn' => '1'], ['vkn' => new VergiKimlikNoRule])->passes());
        $this->assertFalse(Validator::make(['vkn' => '1'], ['vkn' => 'vkn'])->passes());
        $this->assertTrue(Validator::make(['vkn' => '0710443373'], ['vkn' => new VergiKimlikNoRule])->passes());
        $this->assertTrue(Validator::make(['vkn' => '0710443373'], ['vkn' => 'vkn'])->passes());
    }

    public function test_it_registers_tr_iban_rule()
    {
        $this->assertFalse(Validator::make(['tr_iban' => '1'], ['tr_iban' => new TrIbanRule])->passes());
        $this->assertFalse(Validator::make(['tr_iban' => '1'], ['tr_iban' => 'tr_iban'])->passes());
        $this->assertTrue(Validator::make(['tr_iban' => 'TR680006200000222990028402'], ['tr_iban' => new TrIbanRule])->passes());
        $this->assertTrue(Validator::make(['tr_iban' => 'TR680006200000222990028402'], ['tr_iban' => 'tr_iban'])->passes());
    }

    public function test_rule_objects_use_package_translations()
    {
        $this->app->setLocale('tr');
        $errors = Validator::make(['kimlik_no' => '1'], ['kimlik_no' => new TcKimlikNoRule])->errors();
        $this->assertSame('Girilen kimlik no eksik veya hatalı.', $errors->first('kimlik_no'));

        $this->app->setLocale('en');
        $errors = Validator::make(['kimlik_no' => '1'], ['kimlik_no' => new TcKimlikNoRule])->errors();
        $this->assertSame('kimlik no is incomplete or invalid.', $errors->first('kimlik_no'));
    }
}
