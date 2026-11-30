<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use App\Models\Setting;

class SettingTest extends TestCase
{
    use RefreshDatabase;

    public function test_setting_helpers_get_and_set()
    {
        Setting::setVal('bank_account', 'BCA 9876543210');
        
        $this->assertEquals('BCA 9876543210', Setting::getVal('bank_account'));
        $this->assertNull(Setting::getVal('non_existent_key'));
        $this->assertEquals('default_value', Setting::getVal('non_existent_key', 'default_value'));

        // Test update existing
        Setting::setVal('bank_account', 'BRI 1122334455');
        $this->assertEquals('BRI 1122334455', Setting::getVal('bank_account'));
    }
}
