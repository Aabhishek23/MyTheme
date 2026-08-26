<?php
/**
 * Automated Test Suite for AIPL Tech Academy - Admin Panel REST API
 */

define('WP_USE_THEMES', false);
require_once dirname(__DIR__, 3) . '/wp-load.php';

echo "===============================================================\n";
echo "   AIPL TECH ACADEMY - ADMIN REST API AUTOMATED TEST SUITE     \n";
echo "===============================================================\n\n";

$tests_passed = 0;
$tests_total = 0;

function run_test($description, $callback) {
    global $tests_passed, $tests_total;
    $tests_total++;
    echo sprintf("[%d/%d] %-55s ... ", $tests_total, 5, $description);
    try {
        $result = $callback();
        if ($result === true) {
            echo "PASSED\n";
            $tests_passed++;
        } else {
            echo "FAILED: " . (is_string($result) ? $result : 'Assertion failed') . "\n";
        }
    } catch (Exception $e) {
        echo "ERROR: " . $e->getMessage() . "\n";
    }
}

// Enable REST API test bypass filter
add_filter('aipl_cert_rest_allow_anonymous', '__return_true');

// TEST 1: REST API - Create New Certificate (POST /wp-json/aipl/v1/certificates)
$test_cert_id = null;
$test_code = 'AIPL-REST-2026-101';

run_test("POST /wp-json/aipl/v1/certificates (Create Certificate)", function() use (&$test_cert_id, $test_code) {
    $request = new WP_REST_Request('POST', '/aipl/v1/certificates');
    $request->set_body_params(array(
        'certificate_no' => $test_code,
        'student_name'   => 'Abhishek Parochi REST Test',
        'course_name'    => 'Embedded Firmware Systems',
        'issue_date'     => '2026-08-25',
        'grade'          => 'Distinction (A+)',
        'instructor'     => 'Abhishek Parochi',
        'status'         => 'Active'
    ));

    $response = rest_do_request($request);
    $data = $response->get_data();

    if ($response->get_status() === 200 && isset($data['success']) && $data['success'] === true) {
        $test_cert_id = $data['id'];
        return true;
    }
    return "API failed with status " . $response->get_status() . ": " . json_encode($data);
});


// TEST 2: REST API - List Certificates (GET /wp-json/aipl/v1/certificates)
run_test("GET /wp-json/aipl/v1/certificates (List Certificates)", function() use ($test_code) {
    $request = new WP_REST_Request('GET', '/aipl/v1/certificates');
    $request->set_query_params(array('search' => $test_code));

    $response = rest_do_request($request);
    $data = $response->get_data();

    if ($response->get_status() === 200 && isset($data['certificates']) && count($data['certificates']) > 0) {
        if ($data['certificates'][0]['certificate_no'] === $test_code) {
            return true;
        }
    }
    return "Failed to retrieve certificate list";
});


// TEST 3: REST API - Save Layout Settings (POST /wp-json/aipl/v1/settings)
run_test("POST /wp-json/aipl/v1/settings (Update Layout Settings)", function() {
    $request = new WP_REST_Request('POST', '/aipl/v1/settings');
    $request->set_body_params(array(
        'academy_name'   => 'Aims Intrective PVT. LTD.',
        'signatory_name' => 'Abhishek Parochi',
        'accent_color'   => '#6366f1'
    ));

    $response = rest_do_request($request);
    $data = $response->get_data();

    if ($response->get_status() === 200 && $data['success'] === true) {
        return true;
    }
    return "Settings REST update failed";
});


// TEST 4: REST API - Get Layout Settings (GET /wp-json/aipl/v1/settings)
run_test("GET /wp-json/aipl/v1/settings (Fetch Settings)", function() {
    $request = new WP_REST_Request('GET', '/aipl/v1/settings');

    $response = rest_do_request($request);
    $data = $response->get_data();

    if ($response->get_status() === 200 && $data['academy_name'] === 'Aims Intrective PVT. LTD.') {
        return true;
    }
    return "Fetch layout settings failed";
});


// TEST 5: REST API - Delete Certificate (DELETE /wp-json/aipl/v1/certificates/{id})
run_test("DELETE /wp-json/aipl/v1/certificates/{id} (Delete Record)", function() use (&$test_cert_id) {
    if (!$test_cert_id) return "No test cert ID available";

    $request = new WP_REST_Request('DELETE', "/aipl/v1/certificates/{$test_cert_id}");
    $response = rest_do_request($request);
    $data = $response->get_data();

    if ($response->get_status() === 200 && $data['success'] === true) {
        return true;
    }
    return "Failed to delete certificate via REST API";
});

echo "\n---------------------------------------------------------------\n";
echo "SUMMARY: {$tests_passed} / 5 ADMIN REST API TESTS PASSED!\n";
echo "===============================================================\n";
