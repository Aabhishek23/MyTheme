<?php
/**
 * Automated Test Suite for AIPL Tech Academy - Certificate Verification API
 */

// Load WordPress Environment
define('WP_USE_THEMES', false);
require_once dirname(__DIR__, 3) . '/wp-load.php';

echo "===============================================================\n";
echo "    AIPL TECH ACADEMY - CERTIFICATE API AUTOMATED TEST SUITE    \n";
echo "===============================================================\n\n";

$tests_passed = 0;
$tests_total = 0;

function run_test($description, $callback) {
    global $tests_passed, $tests_total;
    $tests_total++;
    echo sprintf("[%d/%d] %-55s ... ", $tests_total, 6, $description);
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

// Setup Test Certificate Record
$test_cert_no = 'AIPL-2026-TEST99';
$test_student = 'Abhishek Parochi Test';
$test_course  = 'Advanced PCB & Hardware Engineering';
$test_date    = '2026-08-25';

$existing = new WP_Query(array(
    'post_type'  => 'certificate',
    'meta_query' => array(array('key' => '_certificate_no', 'value' => $test_cert_no))
));
if ($existing->have_posts()) {
    $existing->the_post();
    $post_id = get_the_ID();
} else {
    $post_id = wp_insert_post(array(
        'post_title'  => $test_student . ' (' . $test_cert_no . ')',
        'post_type'   => 'certificate',
        'post_status' => 'publish'
    ));
}
wp_reset_postdata();

update_post_meta($post_id, '_student_name', $test_student);
update_post_meta($post_id, '_certificate_no', $test_cert_no);
update_post_meta($post_id, '_course_name', $test_course);
update_post_meta($post_id, '_batch_name', 'Batch 2026-TEST');
update_post_meta($post_id, '_issue_date', $test_date);
update_post_meta($post_id, '_completion_grade', 'Distinction (A+)');
update_post_meta($post_id, '_instructor_name', 'Abhishek Parochi (Director)');
update_post_meta($post_id, '_certificate_status', 'Active');


// TEST 1: Valid Certificate Verification API
run_test("Verify Valid Certificate Code ('{$test_cert_no}')", function() use ($test_cert_no, $test_student, $test_course) {
    $res = mytheme_verify_certificate_record($test_cert_no, $test_student);
    if (!$res['success']) return "Expected success response";
    if ($res['verified'] !== true) return "Verified flag not set";
    if ($res['certificate_no'] !== $test_cert_no) return "Certificate code mismatch";
    if ($res['student_name'] !== $test_student) return "Student name mismatch";
    if ($res['course_name'] !== $test_course) return "Course name mismatch";
    if ($res['batch'] !== 'Batch 2026-TEST') return "Batch mismatch";
    return true;
});


// TEST 2: Invalid Certificate Number API Query
run_test("Verify Invalid Certificate Code Handling", function() {
    $res = mytheme_verify_certificate_record('INVALID-NONEXISTENT-999');
    if ($res['success'] === false && strpos($res['message'], 'No certificate found') !== false) {
        return true;
    }
    return "Expected 'No certificate found' error message";
});


// TEST 3: Empty Certificate Input Handling
run_test("Verify Empty Certificate Number Input Check", function() {
    $res = mytheme_verify_certificate_record('');
    if ($res['success'] === false && strpos($res['message'], 'Please enter a Certificate Number') !== false) {
        return true;
    }
    return "Expected empty certificate error message";
});


// TEST 4: Candidate Name Mismatch Check
run_test("Verify Candidate Name Mismatch Check", function() use ($test_cert_no) {
    $res = mytheme_verify_certificate_record($test_cert_no, 'Unrelated Person Name');
    if ($res['success'] === false && strpos($res['message'], 'does not match') !== false) {
        return true;
    }
    return "Expected candidate name mismatch error message";
});


// TEST 5: Revoked Certificate Status API Check
run_test("Verify Revoked Certificate Status Handling", function() use ($post_id, $test_cert_no, $test_student) {
    update_post_meta($post_id, '_certificate_status', 'Revoked');
    $res = mytheme_verify_certificate_record($test_cert_no, $test_student);
    update_post_meta($post_id, '_certificate_status', 'Active'); // reset

    if ($res['success'] === false && strpos($res['message'], 'REVOKED') !== false) {
        return true;
    }
    return "Expected Revoked status error message";
});


// TEST 6: Certificate Settings Options API
run_test("Verify Certificate Template Options Storage", function() {
    update_option('aipl_cert_academy_name', 'AIPL TECH ACADEMY VERIFIED');
    $val = get_option('aipl_cert_academy_name');
    if ($val === 'AIPL TECH ACADEMY VERIFIED') {
        return true;
    }
    return "Failed to save option in database";
});


// Clean up test certificate record
wp_delete_post($post_id, true);

echo "\n---------------------------------------------------------------\n";
echo "SUMMARY: {$tests_passed} / 6 TESTS PASSED SUCCESSFULLY!\n";
echo "===============================================================\n";
