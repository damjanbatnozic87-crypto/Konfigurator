<?php

require_once 'app/Services/CompatibilityService.php';

class ResultController
{
    public function index()
    {
        $purpose = $_POST['purpose'] ?? '';
        $budget = $_POST['budget'] ?? '';

        $components = $_POST['components'] ?? '';

        $componentTypes =
    $_POST['componentType'] ?? [];

        $service = new CompatibilityService();

        $advice =
    $service->getPurposeAdvice($purpose);

        $result =
    $service->analyze(
        $components,
        $componentTypes
    );

        require 'app/Views/result.php';
    }
}