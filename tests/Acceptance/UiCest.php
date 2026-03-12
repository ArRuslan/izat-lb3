<?php

declare(strict_types=1);

namespace Tests\Acceptance;

use Tests\Support\AcceptanceTester;

final class UiCest {
    public function pageWorks(AcceptanceTester $I) {
        $I->amOnPage("/");
        $I->see("First number");
        $I->see("Second number");
        $I->see("Add");
        $I->see("Subtract");
        $I->see("Multiply");
        $I->see("Divide");
        $I->see("Calculate");
        $I->dontSee("Result");
    }

    public function addOperation(AcceptanceTester $I) {
        $I->amOnPage("/");
        $I->fillField("a", "1");
        $I->fillField("b", "2");
        $I->selectOption("select#operation", "add");
        $I->click("Calculate");
        $I->see("Result");
        $I->seeInField("input#num-result", "3");
    }

    public function subOperation(AcceptanceTester $I) {
        $I->amOnPage("/");
        $I->fillField("a", "1");
        $I->fillField("b", "2");
        $I->selectOption("select#operation", "sub");
        $I->click("Calculate");
        $I->see("Result");
        $I->seeInField("input#num-result", "-1");
    }

    public function mulOperation(AcceptanceTester $I) {
        $I->amOnPage("/");
        $I->fillField("a", "1");
        $I->fillField("b", "2");
        $I->selectOption("select#operation", "mul");
        $I->click("Calculate");
        $I->see("Result");
        $I->seeInField("input#num-result", "2");
    }

    public function divOperation(AcceptanceTester $I) {
        $I->amOnPage("/");
        $I->fillField("a", "1");
        $I->fillField("b", "2");
        $I->selectOption("select#operation", "div");
        $I->click("Calculate");
        $I->see("Result");
        $I->seeInField("input#num-result", "0.500");
    }

    public function divByZeroFail(AcceptanceTester $I) {
        $I->amOnPage("/");
        $I->fillField("a", "1");
        $I->fillField("b", "0");
        $I->selectOption("select#operation", "div");
        $I->click("Calculate");
        $I->dontSee("Result");
        $I->see("Can't divide by zero!");
    }

    public function invalidParamNumberAFail(AcceptanceTester $I) {
        $I->amOnPage("/");
        $I->fillField("a", "aasd");
        $I->fillField("b", "0");
        $I->selectOption("select#operation", "div");
        $I->click("Calculate");
        $I->dontSee("Result");
        $I->see("Invalid number: aasd");
    }

    public function invalidParamNumberBFail(AcceptanceTester $I) {
        $I->amOnPage("/");
        $I->fillField("a", "123");
        $I->fillField("b", "qwe");
        $I->selectOption("select#operation", "add");
        $I->click("Calculate");
        $I->dontSee("Result");
        $I->see("Invalid number: qwe");
    }
}
