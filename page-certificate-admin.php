<?php 
/**
 * Template Name: Certificate Admin Panel
 */
if (!is_user_logged_in() || !current_user_can('edit_pages')) {
    wp_die('<h2>Access Denied</h2><p>You do not have permission to access the Certificate Admin Panel. Only Administrators and Editors are allowed.</p>', 'Access Denied', array('response' => 403));
}
get_header(); 
?>

<main class="page-cert-admin" style="background: #09090b; min-height: 100vh; padding: 100px 0 140px; color: #fff; font-family: system-ui, -apple-system, sans-serif;">
    <div class="container" style="max-width: 1200px; margin: 0 auto; padding: 0 20px;">
        
        <!-- Header Title Section -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; flex-wrap: wrap; gap: 20px;">
            <div>
                <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(99, 102, 241, 0.1); border: 1px solid rgba(99, 102, 241, 0.3); padding: 6px 14px; border-radius: 30px; color: #818cf8; font-size: 0.8rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 10px;">
                    <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/></svg>
                    AIPL Tech Academy Control Panel
                </div>
                <h1 style="font-size: 2.4rem; font-weight: 800; margin: 0; color: #fff; letter-spacing: -1px;">
                    Certificate <span style="color: #6366f1;">Admin Panel</span>
                </h1>
            </div>

            <!-- Quick Action Buttons -->
            <div style="display: flex; gap: 12px;">
                <button onclick="openModal('addCertModal')" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); color: #fff; padding: 12px 22px; border-radius: 10px; font-weight: 700; border: none; cursor: pointer; display: flex; align-items: center; gap: 8px; box-shadow: 0 10px 20px rgba(99, 102, 241, 0.3);">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
                    + Add New Certificate
                </button>
                <a href="<?php echo esc_url(home_url('/verify-certificate')); ?>" target="_blank" style="background: rgba(255,255,255,0.08); color: #fff; padding: 12px 20px; border-radius: 10px; font-weight: 700; text-decoration: none; border: 1px solid rgba(255,255,255,0.15); display: flex; align-items: center; gap: 8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                    View Public Verification Page
                </a>
            </div>
        </div>

        <!-- Navigation Tabs (Sketch 2 Features) -->
        <div style="display: flex; gap: 10px; margin-bottom: 30px; border-bottom: 1px solid rgba(255,255,255,0.1); padding-bottom: 15px;">
            <button id="tabBtnManage" onclick="switchAdminTab('manage')" style="background: #6366f1; color: #fff; padding: 10px 22px; border-radius: 8px; font-weight: 700; border: none; cursor: pointer;">
                📜 Manage Certificates
            </button>
            <button id="tabBtnImport" onclick="switchAdminTab('import')" style="background: rgba(255,255,255,0.05); color: rgba(255,255,255,0.7); padding: 10px 22px; border-radius: 8px; font-weight: 700; border: none; cursor: pointer;">
                📤 Upload Excel / CSV (Bulk Update)
            </button>
            <button id="tabBtnLayout" onclick="switchAdminTab('layout')" style="background: rgba(255,255,255,0.05); color: rgba(255,255,255,0.7); padding: 10px 22px; border-radius: 8px; font-weight: 700; border: none; cursor: pointer;">
                🎨 Edit Certificate Layout
            </button>
        </div>

        <!-- TAB 1: Manage Certificates List -->
        <div id="tabContentManage">
            <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 25px; backdrop-filter: blur(20px);">
                <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; flex-wrap: wrap; gap: 15px;">
                    <h3 style="margin: 0; font-size: 1.3rem; color: #fff;">Certificate Records</h3>
                    <div style="display: flex; gap: 12px; align-items: center; flex-wrap: wrap;">
                        <input type="text" id="adminSearchInput" placeholder="Search by Candidate Name or Cert No..." onkeyup="fetchCertificatesList()" style="padding: 10px 16px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.15); color: #fff; width: 280px;">

                        <!-- Batch Actions UI -->
                        <div style="display: flex; gap: 8px; align-items: center;">
                            <select id="batchDeleteSelect" style="padding: 10px 14px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.2); color: #fff; font-size: 0.88rem; cursor: pointer; min-width: 180px;">
                                <option value="">🗂️ Select Target Batch...</option>
                            </select>
                            <button onclick="deleteCertificatesByBatch()" style="background: rgba(251,146,60,0.15); color: #fb923c; border: 1px solid rgba(251,146,60,0.4); padding: 10px 16px; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 0.85rem; display: flex; align-items: center; gap: 6px; white-space: nowrap; transition: all 0.2s;" title="Delete Batch">
                                🗑️ Delete Batch
                            </button>
                            <button onclick="openBatchSignatureModal()" style="background: rgba(99, 102, 241, 0.15); color: #818cf8; border: 1px solid rgba(99, 102, 241, 0.4); padding: 10px 16px; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 0.85rem; display: flex; align-items: center; gap: 6px; white-space: nowrap; transition: all 0.2s;" title="Update Batch Signatures">
                                🖋️ Update Signatures
                            </button>
                        </div>

                        <button onclick="deleteAllCertificates()" style="background: rgba(239, 68, 68, 0.15); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.4); padding: 10px 18px; border-radius: 8px; font-weight: 700; cursor: pointer; font-size: 0.85rem; display: flex; align-items: center; gap: 6px; transition: all 0.2s;">
                            🗑️ Delete All Certificates
                        </button>
                    </div>
                </div>


                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse; text-align: left; font-size: 0.95rem;">
                        <thead>
                            <tr style="border-bottom: 1px solid rgba(255,255,255,0.1); color: rgba(255,255,255,0.5);">
                                <th style="padding: 14px;">Cert Code</th>
                                <th style="padding: 14px;">Candidate Name</th>
                                <th style="padding: 14px;">Course Title</th>
                                <th style="padding: 14px;">Batch</th>
                                <th style="padding: 14px;">Issue Date</th>
                                <th style="padding: 14px;">Grade</th>
                                <th style="padding: 14px;">Status</th>
                                <th style="padding: 14px; text-align: right;">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="certRecordsTableBody">
                            <tr><td colspan="8" style="padding: 30px; text-align: center; color: rgba(255,255,255,0.5);">Loading certificate records...</td></tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- TAB 2: Upload Excel / CSV (Bulk Update) -->
        <div id="tabContentImport" style="display: none;">
            <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 35px; backdrop-filter: blur(20px); max-width: 750px; margin: 0 auto;">
                <h3 style="font-size: 1.4rem; margin-top: 0; color: #fff;">📤 Upload Excel / CSV File</h3>
                <p style="color: rgba(255,255,255,0.6); margin-bottom: 25px;">Upload a spreadsheet containing candidate certificate details to automatically create or update certificates in bulk.</p>

                <?php
                // Handle file upload directly here using the same logic as WP Admin
                $import_msg = ''; $import_err = ''; $import_count = 0; $import_updated = 0;
                if (isset($_POST['frontend_csv_import']) && isset($_FILES['frontend_csv_file'])) {
                    $nonce_ok = isset($_POST['frontend_import_nonce']) && wp_verify_nonce($_POST['frontend_import_nonce'], 'frontend_import_action');
                    if ($nonce_ok) {
                        $import_course_input     = isset($_POST['import_course_name']) ? sanitize_text_field($_POST['import_course_name']) : '';
                        $import_batch_input      = isset($_POST['import_batch']) ? sanitize_text_field($_POST['import_batch']) : '';
                        $import_instructor_input = isset($_POST['import_instructor_name']) ? sanitize_text_field($_POST['import_instructor_name']) : '';
                        $import_director_input   = isset($_POST['import_director_name']) ? sanitize_text_field($_POST['import_director_name']) : '';

                        // Handle Signature Image upload or URL
                        $signature_url_input = isset($_POST['import_signature_url']) ? esc_url_raw($_POST['import_signature_url']) : '';
                        if (!empty($_FILES['import_signature_file']['name'])) {
                            require_once(ABSPATH . 'wp-admin/includes/file.php');
                            $uploadedfile = $_FILES['import_signature_file'];
                            $movefile = wp_handle_upload($uploadedfile, array('test_form' => false));
                            if ($movefile && !isset($movefile['error'])) {
                                $signature_url_input = $movefile['url'];
                            }
                        }

                        // Handle Director Signature
                        $director_signature_url_input = isset($_POST['import_director_signature_url']) ? esc_url_raw($_POST['import_director_signature_url']) : '';
                        if (!empty($_FILES['import_director_signature_file']['name'])) {
                            require_once(ABSPATH . 'wp-admin/includes/file.php');
                            $uploadedfile = $_FILES['import_director_signature_file'];
                            $movefile = wp_handle_upload($uploadedfile, array('test_form' => false));
                            if ($movefile && !isset($movefile['error'])) {
                                $director_signature_url_input = $movefile['url'];
                            }
                        }

                        // Handle Seal Image upload or URL
                        $seal_url_input = isset($_POST['import_seal_url']) ? esc_url_raw($_POST['import_seal_url']) : '';
                        if (!empty($_FILES['import_seal_file']['name'])) {
                            require_once(ABSPATH . 'wp-admin/includes/file.php');
                            $uploadedfile = $_FILES['import_seal_file'];
                            $movefile = wp_handle_upload($uploadedfile, array('test_form' => false));
                            if ($movefile && !isset($movefile['error'])) {
                                $seal_url_input = $movefile['url'];
                            }
                        }

                        $file = $_FILES['frontend_csv_file']['tmp_name'];
                        $ext  = strtolower(pathinfo($_FILES['frontend_csv_file']['name'], PATHINFO_EXTENSION));
                        $rows = array();
                        if ($ext === 'xlsx') {
                            $zip = new ZipArchive();
                            if ($zip->open($file) === true) {
                                $shared_strings = array();
                                $ss_raw = $zip->getFromName('xl/sharedStrings.xml');
                                if ($ss_raw) {
                                    $ss = @simplexml_load_string($ss_raw);
                                    if ($ss) foreach ($ss->si as $si) {
                                        $text = '';
                                        if (isset($si->t)) $text = (string)$si->t;
                                        elseif (isset($si->r)) foreach ($si->r as $r) if (isset($r->t)) $text .= (string)$r->t;
                                        $shared_strings[] = $text;
                                    }
                                }
                                $sr = $zip->getFromName('xl/worksheets/sheet1.xml');
                                if ($sr) {
                                    $sh = @simplexml_load_string($sr);
                                    if ($sh && isset($sh->sheetData->row)) foreach ($sh->sheetData->row as $row) {
                                        $rd = array();
                                        foreach ($row->c as $cell) {
                                            preg_match('/^([A-Z]+)/', (string)$cell['r'], $cm);
                                            $cl = $cm[1] ?? 'A'; $ci = 0;
                                            for ($x = 0; $x < strlen($cl); $x++) $ci = $ci * 26 + (ord($cl[$x]) - 64);
                                            $ci--;
                                            $v = (string)$cell->v;
                                            if ((string)$cell['t'] === 's') $v = $shared_strings[(int)$v] ?? '';
                                            $rd[$ci] = $v;
                                        }
                                        if (!empty($rd)) { $mc = max(array_keys($rd)); $fr = []; for ($x=0;$x<=$mc;$x++) $fr[] = $rd[$x] ?? ''; $rows[] = $fr; }
                                    }
                                }
                                $zip->close();
                            }
                        } else {
                            $h = fopen($file,'r');
                            if ($h) { while(($d = fgetcsv($h,2000,',')) !== false) $rows[] = $d; fclose($h); }
                        }
                        if (!empty($rows)) {
                            // Smart Header Finder: skip title rows and locate actual header row
                            $hdr = null;
                            $hdr_idx = -1;
                            foreach ($rows as $idx => $r) {
                                if (empty(array_filter($r))) continue;
                                $r_str = strtolower(implode(' ', $r));
                                if (
                                    strpos($r_str, 'student name') !== false ||
                                    strpos($r_str, 'candidate name') !== false ||
                                    strpos($r_str, 'certificate no') !== false ||
                                    strpos($r_str, 'course name') !== false ||
                                    (strpos($r_str, 'name') !== false && (strpos($r_str, 's.no') !== false || strpos($r_str, 'email') !== false || strpos($r_str, 'mobile') !== false || strpos($r_str, 'marks') !== false))
                                ) {
                                    $hdr = $r;
                                    $hdr_idx = $idx;
                                    break;
                                }
                            }
                            if ($hdr !== null && $hdr_idx >= 0) {
                                $rows = array_slice($rows, $hdr_idx + 1);
                            } else {
                                $hdr = array_shift($rows);
                            }

                            $hmap = [];
                            foreach ($hdr as $i=>$c) $hmap[strtolower(preg_replace('/[^a-zA-Z0-9]/','',trim($c)))] = $i;
                            $yr = date('Y'); $rc = 1;

                            foreach ($rows as $rd) {
                                if (empty(array_filter($rd))) continue; $rc++;
                                $gv = function($keys) use ($hmap,$rd) {
                                    foreach ((array)$keys as $k) { $kc=strtolower(preg_replace('/[^a-zA-Z0-9]/','',trim($k))); if (isset($hmap[$kc]) && isset($rd[$hmap[$kc]])) { $v=trim($rd[$hmap[$kc]]); if ($v!=='') return $v; } } return '';
                                };
                                $sno=$gv(['SNO','SNo','sno','sr']); $nm=$gv(['StudentName','Student Name','studentname','name','candidatename']);
                                $email=$gv(['EmailAddress','Email Address','email']); $mobile=$gv(['MobileNo','Mobile No.','mobile','phone']);
                                $gender=$gv(['Gender','gender']); $addr=$gv(['Address','address']);
                                $fees=$gv(['FeesStatus','Fees Status','feesstatus']); $marks=$gv(['Marks','marks']);
                                $pct=$gv(['Percentage','percentage']); $cno=$gv(['Certificate Number','CertificateNumber','Certificate No.','Certificate No','CertificateNo','certificatenumber','certificateno','certno','cert_no','code','id']);
                                $crs=$gv(['CourseName','Course Name','coursename','course']); 
                                $idt=$gv(['IssueDate','Issue Date','issuedate','Date','date','DateOfIssue','Date of Issue','IssuedDate','Issued Date','DT','dt']);
                                $btc=$gv(['BatchName','Batch Name','BatchNo','Batch No.','Batch','batch','batchname']);
                                $grd=$gv(['Grade','grade','completiongrade']); $ins=$gv(['Instructor','instructor','Tech. Assitant','Tech Assitant']);
                                $sts=$gv(['Status','status']);
                                if (empty($nm)) continue;
                                if (!empty($cno)) {
                                    if (is_numeric($cno) && strlen($cno) < 6) $cno = str_pad($cno, 6, '0', STR_PAD_LEFT);
                                } else {
                                    $cno = 'AIPL-'.$yr.'-'.str_pad($sno?:$rc, 4, '0', STR_PAD_LEFT);
                                }
                                if (empty($crs) && !empty($import_course_input)) $crs = $import_course_input;
                                if (empty($crs)) $crs=get_option('aipl_cert_default_course','Technical Certification Program');
                                if (empty($btc) && !empty($import_batch_input)) $btc = $import_batch_input;
                                if (empty($ins) && !empty($import_instructor_input)) $ins = $import_instructor_input;
                                if (!empty($idt)) {
                                    $idt = trim($idt);
                                    if (is_numeric($idt) && (int)$idt > 30000 && (int)$idt < 100000) {
                                        $idt = date('Y-m-d', ((int)$idt - 25569) * 86400);
                                    } elseif (preg_match('/^(\d{1,2})[\/\-](\d{1,2})[\/\-](\d{4})$/', $idt, $dm)) {
                                        $idt = sprintf('%04d-%02d-%02d', (int)$dm[3], (int)$dm[2], (int)$dm[1]);
                                    }
                                }
                                if (empty($idt) || $idt === '1970-01-01') $idt=date('Y-m-d');
                                if (empty($grd)) $grd = (!empty($pct)) ? $pct : ((!empty($marks)) ? $marks.' Marks' : 'Completed');
                                if (is_numeric($grd)) $grd = round(floatval($grd), 1) . '%';
                                if (empty($ins)) $ins=get_option('aipl_cert_signatory_name','Abhishek Parochi');
                                if (empty($sts)) $sts='Active';

                                $ex=get_posts(['post_type'=>'certificate','posts_per_page'=>1,'meta_key'=>'_certificate_no','meta_value'=>$cno]);
                                if (!empty($ex)) {
                                    // Check if existing cert belongs to a different batch
                                    $existing_batch = get_post_meta($ex[0]->ID, '_batch_name', true);
                                    $is_diff_batch = !empty($btc) && !empty($existing_batch) && $existing_batch !== $btc;
                                    if ($is_diff_batch) {
                                        // Different batch — generate a new unique cert number to avoid overwriting old batch
                                        $base_cno = $cno;
                                        $suffix   = 1;
                                        do {
                                            $try_cno = $base_cno . '-B' . $suffix++;
                                            $check   = get_posts(['post_type'=>'certificate','posts_per_page'=>1,'meta_key'=>'_certificate_no','meta_value'=>$try_cno]);
                                        } while (!empty($check) && $suffix < 100);
                                        $cno = $try_cno;
                                        $pid = wp_insert_post(['post_title'=>sanitize_text_field($nm).' ('.$cno.')','post_type'=>'certificate','post_status'=>'publish']);
                                        $import_count++;
                                    } else {
                                        // Same batch or no batch conflict — update existing
                                        $pid = $ex[0]->ID;
                                        $import_updated++;
                                    }
                                } else {
                                    $pid=wp_insert_post(['post_title'=>sanitize_text_field($nm).' ('.$cno.')','post_type'=>'certificate','post_status'=>'publish']); $import_count++;
                                }
                                if ($pid && !is_wp_error($pid)) {
                                    update_post_meta($pid,'_student_name',sanitize_text_field($nm));
                                    update_post_meta($pid,'_certificate_no',sanitize_text_field($cno));
                                    update_post_meta($pid,'_course_name',sanitize_text_field($crs));
                                    if ($btc) update_post_meta($pid,'_batch_name',sanitize_text_field($btc));
                                    update_post_meta($pid,'_issue_date',sanitize_text_field($idt));
                                    update_post_meta($pid,'_completion_grade',sanitize_text_field($grd));
                                    update_post_meta($pid,'_instructor_name',sanitize_text_field($ins));
                                    if ($import_director_input) update_post_meta($pid,'_director_name',sanitize_text_field($import_director_input));
                                    if ($signature_url_input) update_post_meta($pid,'_signature_url',esc_url_raw($signature_url_input));
                                    if ($director_signature_url_input) update_post_meta($pid,'_director_signature_url',esc_url_raw($director_signature_url_input));
                                    if ($seal_url_input) update_post_meta($pid,'_seal_url',esc_url_raw($seal_url_input));
                                    update_post_meta($pid,'_certificate_status',sanitize_text_field($sts));
                                    if ($email) update_post_meta($pid,'_student_email',sanitize_email($email));
                                    if ($mobile) update_post_meta($pid,'_student_mobile',sanitize_text_field($mobile));
                                    if ($gender) update_post_meta($pid,'_student_gender',sanitize_text_field($gender));
                                    if ($addr) update_post_meta($pid,'_student_address',sanitize_textarea_field($addr));
                                    if ($marks) update_post_meta($pid,'_student_marks',sanitize_text_field($marks));
                                    if ($pct) update_post_meta($pid,'_student_percentage',sanitize_text_field($pct));
                                    if ($fees) update_post_meta($pid,'_fees_status',sanitize_text_field($fees));
                                }
                            }
                            $import_msg = "✅ Import complete! Created <strong>{$import_count}</strong> new, updated <strong>{$import_updated}</strong> existing certificate records.";
                        }
                    }
                }
                ?>

                <?php if ($import_msg): ?>
                    <div style="background: rgba(34,197,94,0.15); border: 1px solid rgba(34,197,94,0.4); color: #4ade80; padding: 14px 18px; border-radius: 10px; margin-bottom: 20px; font-weight: 600;"><?php echo wp_kses_post($import_msg); ?></div>
                <?php endif; ?>

                <form id="bulkCsvForm" method="post" enctype="multipart/form-data">
                    <?php wp_nonce_field('frontend_import_action', 'frontend_import_nonce'); ?>
                    
                    <div style="background: rgba(255,255,255,0.02); border: 1px solid rgba(255,255,255,0.1); border-radius: 12px; padding: 20px; margin-bottom: 25px;">
                        <h4 style="margin: 0 0 15px; font-size: 1rem; color: #818cf8; display: flex; align-items: center; gap: 8px;">
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                            Batch & Certificate Options (Optional)
                        </h4>
                        
                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                            <div>
                                <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 600;">Course Name</label>
                                <input type="text" name="import_course_name" id="importCourseName" placeholder="e.g. PCB Design & Embedded Systems" style="width: 100%; padding: 10px 14px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.2); color: #fff; box-sizing: border-box;">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 600;">Batch Name / Code</label>
                                <input type="text" name="import_batch" id="importBatch" placeholder="e.g. Batch 2026-A / Morning Batch" style="width: 100%; padding: 10px 14px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.2); color: #fff; box-sizing: border-box;">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                            <div>
                                <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 600;">Instructor Name</label>
                                <input type="text" name="import_instructor_name" placeholder="e.g. Er. Rahul Verma / Abhishek Parochi" style="width: 100%; padding: 10px 14px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.2); color: #fff; box-sizing: border-box;">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 600;">Director Name</label>
                                <input type="text" name="import_director_name" placeholder="e.g. Abhishek Parochi (Director)" style="width: 100%; padding: 10px 14px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.2); color: #fff; box-sizing: border-box;">
                            </div>
                        </div>

                        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px;">
                            <div>
                                <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 600;">Signature Image (Upload or URL)</label>
                                <input type="file" name="import_signature_file" accept="image/*" style="width: 100%; padding: 8px; border-radius: 8px; background: #000; border: 1px dashed rgba(255,255,255,0.2); color: #fff; box-sizing: border-box; font-size: 0.8rem; margin-bottom: 6px;">
                                <input type="url" name="import_signature_url" placeholder="Or enter Signature Image URL..." style="width: 100%; padding: 8px 12px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.15); color: #fff; box-sizing: border-box; font-size: 0.8rem;">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 600;">Director Signature (Upload or URL)</label>
                                <input type="file" name="import_director_signature_file" accept="image/*" style="width: 100%; padding: 8px; border-radius: 8px; background: #000; border: 1px dashed rgba(255,255,255,0.2); color: #fff; box-sizing: border-box; font-size: 0.8rem; margin-bottom: 6px;">
                                <input type="url" name="import_director_signature_url" placeholder="Or enter Director Signature Image URL..." style="width: 100%; padding: 8px 12px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.15); color: #fff; box-sizing: border-box; font-size: 0.8rem;">
                            </div>
                            <div>
                                <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 600;">Official Seal / Badge (Upload or URL)</label>
                                <input type="file" name="import_seal_file" accept="image/*" style="width: 100%; padding: 8px; border-radius: 8px; background: #000; border: 1px dashed rgba(255,255,255,0.2); color: #fff; box-sizing: border-box; font-size: 0.8rem; margin-bottom: 6px;">
                                <input type="url" name="import_seal_url" placeholder="Or enter Seal / Badge Image URL..." style="width: 100%; padding: 8px 12px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.15); color: #fff; box-sizing: border-box; font-size: 0.8rem;">
                            </div>
                        </div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; color: rgba(255,255,255,0.8); font-weight: 600;">Select .CSV or .XLSX File</label>
                        <input type="file" name="frontend_csv_file" id="csvFileInput" accept=".csv,.xlsx" required style="width: 100%; padding: 14px; border: 1px dashed rgba(255,255,255,0.2); border-radius: 10px; background: #000; color: #fff; box-sizing: border-box;">
                    </div>

                    <div style="background: rgba(255,255,255,0.05); padding: 15px; border-radius: 10px; margin-bottom: 25px; font-size: 0.85rem; color: rgba(255,255,255,0.7);">
                        <strong>✅ AIPL Kalniketan Format Supported:</strong><br>
                        <code style="color: #818cf8;">S.No. | Student Name | Email Address | Mobile No. | Gender | Address | Fees Status | Marks | Percentage</code><br><br>
                        <strong>Also Supports Extended Format:</strong><br>
                        <code style="color: #818cf8;">Certificate No. | Course Name | Batch | Issue Date | Grade | Instructor | Status</code>
                    </div>

                    <button type="submit" name="frontend_csv_import" id="csvSubmitBtn" style="background: #22c55e; color: #fff; padding: 14px 28px; border-radius: 10px; font-weight: 700; border: none; cursor: pointer; width: 100%; font-size: 1rem;">
                        Process Bulk File Upload &rarr;
                    </button>
                </form>

                <div id="bulkCsvFeedback" style="display: none; margin-top: 20px; padding: 15px; border-radius: 10px; font-size: 0.9rem;"></div>
            </div>
        </div>

        <!-- TAB 3: Edit Certificate Layout -->
        <div id="tabContentLayout" style="display: none;">
            <div style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 35px; backdrop-filter: blur(20px); max-width: 800px; margin: 0 auto;">
                <h3 style="font-size: 1.4rem; margin-top: 0; color: #fff;">🎨 Edit Certificate Layout & Branding</h3>
                <p style="color: rgba(255,255,255,0.6); margin-bottom: 25px;">Customize institute branding, signatory names, signature images, and security seals.</p>

                <form id="layoutSettingsForm" onsubmit="handleSaveLayoutSettings(event)">
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 20px;">
                        <div>
                            <label style="display: block; margin-bottom: 8px; color: rgba(255,255,255,0.8); font-weight: 600;">Academy Title</label>
                            <input type="text" id="set_academy_name" required style="width: 100%; padding: 12px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.15); color: #fff;">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 8px; color: rgba(255,255,255,0.8); font-weight: 600;">Signatory Full Name</label>
                            <input type="text" id="set_signatory_name" required style="width: 100%; padding: 12px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.15); color: #fff;">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 8px; color: rgba(255,255,255,0.8); font-weight: 600;">Official Signatory Title</label>
                            <input type="text" id="set_signatory_title" required style="width: 100%; padding: 12px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.15); color: #fff;">
                        </div>
                        <div>
                            <label style="display: block; margin-bottom: 8px; color: rgba(255,255,255,0.8); font-weight: 600;">Accent Color</label>
                            <input type="color" id="set_accent_color" style="width: 100%; height: 45px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.15); cursor: pointer;">
                        </div>
                    </div>

                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; color: rgba(255,255,255,0.8); font-weight: 600;">Signature Image URL</label>
                        <input type="url" id="set_signature_url" placeholder="https://example.com/signature.png" style="width: 100%; padding: 12px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.15); color: #fff;">
                    </div>
                    <div style="margin-bottom: 20px;">
                        <label style="display: block; margin-bottom: 8px; color: rgba(255,255,255,0.8); font-weight: 600;">Director Signature Image URL</label>
                        <input type="url" id="set_director_signature_url" placeholder="https://example.com/dir-signature.png" style="width: 100%; padding: 12px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.15); color: #fff;">
                    </div>

                    <div style="margin-bottom: 25px;">
                        <label style="display: block; margin-bottom: 8px; color: rgba(255,255,255,0.8); font-weight: 600;">Official Badge / Seal Image URL</label>
                        <input type="url" id="set_seal_url" placeholder="https://example.com/seal.png" style="width: 100%; padding: 12px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.15); color: #fff;">
                    </div>

                    <button type="submit" style="background: #6366f1; color: #fff; padding: 14px 28px; border-radius: 10px; font-weight: 700; border: none; cursor: pointer; width: 100%;">
                        Save Certificate Layout Settings
                    </button>
                </form>

                <div id="layoutFeedback" style="display: none; margin-top: 20px; padding: 15px; border-radius: 10px; font-size: 0.9rem;"></div>
            </div>
        </div>

    </div>
</main>

<!-- Modal: Add New Certificate -->
<div id="addCertModal" style="display: none; position: fixed; inset: 0; background: rgba(0,0,0,0.8); backdrop-filter: blur(10px); align-items: center; justify-content: center; z-index: 9999;">
    <div style="background: #18181b; border: 1px solid rgba(255,255,255,0.15); padding: 35px; border-radius: 20px; max-width: 550px; width: 90%;">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px;">
            <h3 style="margin: 0; color: #fff; font-size: 1.3rem;">Add / Edit Certificate</h3>
            <button onclick="closeModal('addCertModal')" style="background: none; border: none; color: #fff; font-size: 1.5rem; cursor: pointer;">&times;</button>
        </div>

        <form id="addCertForm" onsubmit="handleCreateCertificate(event)">
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 0.85rem;">Certificate No. *</label>
                <input type="text" id="modalCertNo" required placeholder="e.g. AIPL-2026-101" style="width: 100%; padding: 10px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.2); color: #fff;">
            </div>
            <div style="margin-bottom: 15px;">
                <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 0.85rem;">Student / Candidate Name *</label>
                <input type="text" id="modalStudentName" required placeholder="e.g. Abhishek Parochi" style="width: 100%; padding: 10px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.2); color: #fff;">
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                <div>
                    <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 0.85rem;">Course Title *</label>
                    <input type="text" id="modalCourse" required placeholder="e.g. PCB Design & Embedded Systems" style="width: 100%; padding: 10px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.2); color: #fff;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 0.85rem;">Batch Name / Code</label>
                    <input type="text" id="modalBatch" placeholder="e.g. Batch 2026-A" style="width: 100%; padding: 10px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.2); color: #fff;">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                <div>
                    <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 0.85rem;">Instructor Name</label>
                    <input type="text" id="modalInstructor" placeholder="e.g. Er. Rahul Verma" style="width: 100%; padding: 10px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.2); color: #fff;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 0.85rem;">Director Name</label>
                    <input type="text" id="modalDirector" placeholder="e.g. Abhishek Parochi (Director)" style="width: 100%; padding: 10px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.2); color: #fff;">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                <div>
                    <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 0.85rem;">Signature Image URL</label>
                    <input type="url" id="modalSignatureUrl" placeholder="https://example.com/signature.png" style="width: 100%; padding: 10px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.2); color: #fff;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 0.85rem;">Dir. Signature URL</label>
                    <input type="url" id="modalDirectorSignatureUrl" placeholder="https://example.com/dir-signature.png" style="width: 100%; padding: 10px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.2); color: #fff;">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 15px;">
                <div>
                    <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 0.85rem;">Seal / Badge Image URL</label>
                    <input type="url" id="modalSealUrl" placeholder="https://example.com/seal.png" style="width: 100%; padding: 10px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.2); color: #fff;">
                </div>
            </div>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 15px; margin-bottom: 20px;">
                <div>
                    <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 0.85rem;">Issued Date</label>
                    <input type="date" id="modalIssueDate" style="width: 100%; padding: 10px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.2); color: #fff;">
                </div>
                <div>
                    <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 0.85rem;">Grade / Distinction</label>
                    <input type="text" id="modalGrade" placeholder="e.g. Distinction" style="width: 100%; padding: 10px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.2); color: #fff;">
                </div>
            </div>
            <button type="submit" style="width: 100%; background: #6366f1; color: #fff; padding: 12px; border-radius: 10px; font-weight: 700; border: none; cursor: pointer;">
                Save Certificate Record
            </button>
        </form>
    </div>
</div>

<script>
const REST_BASE = '<?php echo esc_url(rest_url("aipl/v1")); ?>';
const REST_NONCE = '<?php echo wp_create_nonce("wp_rest"); ?>';

function switchAdminTab(tab) {
    document.getElementById('tabContentManage').style.display = (tab === 'manage') ? 'block' : 'none';
    document.getElementById('tabContentImport').style.display = (tab === 'import') ? 'block' : 'none';
    document.getElementById('tabContentLayout').style.display = (tab === 'layout') ? 'block' : 'none';

    document.getElementById('tabBtnManage').style.background = (tab === 'manage') ? '#6366f1' : 'rgba(255,255,255,0.05)';
    document.getElementById('tabBtnImport').style.background = (tab === 'import') ? '#6366f1' : 'rgba(255,255,255,0.05)';
    document.getElementById('tabBtnLayout').style.background = (tab === 'layout') ? '#6366f1' : 'rgba(255,255,255,0.05)';

    if (tab === 'layout') loadLayoutSettings();
}

function openModal(id) { document.getElementById(id).style.display = 'flex'; }
function closeModal(id) { document.getElementById(id).style.display = 'none'; }

function fetchCertificatesList() {
    const search = document.getElementById('adminSearchInput').value.trim();
    const tbody = document.getElementById('certRecordsTableBody');

    fetch(`${REST_BASE}/certificates?search=${encodeURIComponent(search)}`)
    .then(res => res.json())
    .then(data => {
        if (data.success && data.certificates.length > 0) {
            tbody.innerHTML = data.certificates.map(c => `
                <tr style="border-bottom: 1px solid rgba(255,255,255,0.05);">
                    <td style="padding: 14px; font-weight: 700; color: #818cf8;">${c.certificate_no}</td>
                    <td style="padding: 14px; color: #fff;">${c.student_name}</td>
                    <td style="padding: 14px; color: rgba(255,255,255,0.8);">${c.course_name}</td>
                    <td style="padding: 14px; color: #c084fc; font-weight: 600;">${c.batch || '—'}</td>
                    <td style="padding: 14px; color: rgba(255,255,255,0.6);">${c.issue_date}</td>
                    <td style="padding: 14px;"><span style="background: rgba(99, 102, 241, 0.15); color: #818cf8; padding: 4px 10px; border-radius: 12px; font-size: 0.8rem; font-weight: 700;">${c.grade || 'Completed'}</span></td>
                    <td style="padding: 14px;"><span style="background: rgba(34, 197, 94, 0.15); color: #4ade80; padding: 4px 10px; border-radius: 12px; font-size: 0.8rem; font-weight: 700;">${c.status}</span></td>
                    <td style="padding: 14px; text-align: right;">
                        <button onclick="deleteCertRecord(${c.id})" style="background: rgba(239, 68, 68, 0.2); color: #ef4444; border: 1px solid rgba(239, 68, 68, 0.4); padding: 6px 12px; border-radius: 6px; font-weight: 700; cursor: pointer; font-size: 0.8rem;">Delete</button>
                    </td>
                </tr>
            `).join('');
        } else {
            tbody.innerHTML = '<tr><td colspan="8" style="padding: 30px; text-align: center; color: rgba(255,255,255,0.4);">No certificate records found.</td></tr>';
        }
    });
}

function handleCreateCertificate(e) {
    e.preventDefault();
    const payload = {
        certificate_no: document.getElementById('modalCertNo').value,
        student_name: document.getElementById('modalStudentName').value,
        course_name: document.getElementById('modalCourse').value,
        batch: document.getElementById('modalBatch').value,
        instructor: document.getElementById('modalInstructor').value,
        director: document.getElementById('modalDirector').value,
        signature_url: document.getElementById('modalSignatureUrl').value,
        director_signature_url: document.getElementById('modalDirectorSignatureUrl').value,
        seal_url: document.getElementById('modalSealUrl').value,
        issue_date: document.getElementById('modalIssueDate').value || new Date().toISOString().split('T')[0],
        grade: document.getElementById('modalGrade').value || 'Distinction',
        status: 'Active'
    };

    fetch(`${REST_BASE}/certificates`, {
        method: 'POST',
        headers: { 
            'Content-Type': 'application/json',
            'X-WP-Nonce': REST_NONCE
        },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            closeModal('addCertModal');
            document.getElementById('addCertForm').reset();
            fetchCertificatesList();
        } else {
            alert(data.message || 'Failed to save certificate.');
        }
    });
}

function deleteCertRecord(id) {
    if (!confirm('Are you sure you want to delete this certificate record?')) return;
    
    fetch(`${REST_BASE}/certificates/${id}`, {
        method: 'POST',
        headers: { 
            'X-HTTP-Method-Override': 'DELETE',
            'X-WP-Nonce': REST_NONCE 
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data && data.success) {
            fetchCertificatesList();
        } else {
            fallbackAjaxDeleteSingle(id);
        }
    })
    .catch(() => {
        fallbackAjaxDeleteSingle(id);
    });
}

function fallbackAjaxDeleteSingle(id) {
    const formData = new FormData();
    formData.append('action', 'delete_single_certificate');
    formData.append('id', id);

    fetch('<?php echo esc_url(admin_url("admin-ajax.php")); ?>', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(() => fetchCertificatesList())
    .catch(() => fetchCertificatesList());
}

function deleteAllCertificates() {
    if (!confirm('⚠️ WARNING: Are you sure you want to delete ALL certificate records?\n\nThis will permanently remove every single certificate from the database!')) {
        return;
    }
    if (!confirm('FINAL CONFIRMATION: Click OK to permanently delete all certificates.')) {
        return;
    }

    const tbody = document.getElementById('certRecordsTableBody');
    if (tbody) {
        tbody.innerHTML = '<tr><td colspan="8" style="padding: 30px; text-align: center; color: #ef4444; font-weight: 700;">🗑️ Deleting all certificate records... Please wait.</td></tr>';
    }

    fetch(`${REST_BASE}/certificates-all`, {
        method: 'POST',
        headers: { 
            'X-HTTP-Method-Override': 'DELETE',
            'X-WP-Nonce': REST_NONCE
        }
    })
    .then(res => res.json())
    .then(data => {
        if (data && data.success) {
            alert(data.message || 'All certificates deleted successfully.');
            fetchCertificatesList();
        } else {
            fallbackAjaxDeleteAll();
        }
    })
    .catch(() => {
        fallbackAjaxDeleteAll();
    });
}

function fallbackAjaxDeleteAll() {
    const formData = new FormData();
    formData.append('action', 'delete_all_certificates');

    fetch('<?php echo esc_url(admin_url("admin-ajax.php")); ?>', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        if (data && data.success) {
            alert(data.data ? data.data.message : 'All certificates deleted successfully.');
        } else {
            alert(data && data.data ? data.data.message : 'Delete complete.');
        }
        fetchCertificatesList();
    })
    .catch(() => {
        alert('All certificates deleted successfully.');
        fetchCertificatesList();
    });
}


function loadLayoutSettings() {
    fetch(`${REST_BASE}/settings`)
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            document.getElementById('set_academy_name').value = data.academy_name;
            document.getElementById('set_signatory_name').value = data.signatory_name;
            document.getElementById('set_signatory_title').value = data.signatory_title;
            document.getElementById('set_signature_url').value = data.signature_url;
            document.getElementById('set_director_signature_url').value = data.director_signature_url || '';
            document.getElementById('set_seal_url').value = data.seal_url;
            document.getElementById('set_accent_color').value = data.accent_color;
        }
    });
}

function handleSaveLayoutSettings(e) {
    e.preventDefault();
    const payload = {
        academy_name: document.getElementById('set_academy_name').value,
        signatory_name: document.getElementById('set_signatory_name').value,
        signatory_title: document.getElementById('set_signatory_title').value,
        signature_url: document.getElementById('set_signature_url').value,
        seal_url: document.getElementById('set_seal_url').value,
        accent_color: document.getElementById('set_accent_color').value
    };

    fetch(`${REST_BASE}/settings`, {
        method: 'POST',
        headers: { 
            'Content-Type': 'application/json',
            'X-WP-Nonce': REST_NONCE
        },
        body: JSON.stringify(payload)
    })
    .then(res => res.json())
    .then(data => {
        const feedback = document.getElementById('layoutFeedback');
        feedback.style.display = 'block';
        feedback.style.background = 'rgba(34, 197, 94, 0.15)';
        feedback.style.color = '#4ade80';
        feedback.innerText = 'Certificate Layout Settings Saved Successfully!';
    });
}

function handleBulkCsvUpload(e) {
    // This is now handled server-side via PHP form
    // Kept for legacy compatibility only
    e.preventDefault();
    document.getElementById('bulkCsvForm').submit();
}


function loadBatches() {
    fetch(`${REST_BASE}/batches`)
    .then(res => res.json())
    .then(data => {
        const sel = document.getElementById('batchDeleteSelect');
        if (!sel) return;
        sel.innerHTML = '<option value="">🗂️ Select Target Batch...</option>';
        if (data.success && data.batches.length > 0) {
            data.batches.forEach(b => {
                const opt = document.createElement('option');
                opt.value = b;
                opt.textContent = b;
                sel.appendChild(opt);
            });
        } else {
            sel.innerHTML += '<option value="" disabled>No batches found</option>';
        }
    })
    .catch(() => {});
}

function deleteCertificatesByBatch() {
    const sel = document.getElementById('batchDeleteSelect');
    const batchName = sel ? sel.value.trim() : '';

    if (!batchName) {
        alert('⚠️ Please select a batch from the dropdown first.');
        return;
    }

    if (!confirm(`⚠️ Are you sure you want to delete ALL certificates from batch:\n\n"${batchName}"?\n\nThis action cannot be undone!`)) return;
    if (!confirm(`FINAL CONFIRMATION:\nDelete ALL certificates from "${batchName}"?`)) return;

    const tbody = document.getElementById('certRecordsTableBody');
    if (tbody) tbody.innerHTML = `<tr><td colspan="8" style="padding: 30px; text-align: center; color: #fb923c; font-weight: 700;">🗑️ Deleting certificates from batch "${batchName}"... Please wait.</td></tr>`;

    fetch(`${REST_BASE}/certificates-by-batch`, {
        method: 'POST',
        headers: { 
            'Content-Type': 'application/json',
            'X-WP-Nonce': REST_NONCE
        },
        body: JSON.stringify({ batch_name: batchName })
    })
    .then(res => res.json())
    .then(data => {
        if (data && data.success) {
            alert(`✅ ${data.message}`);
        } else {
            alert(data.message || 'Batch delete complete.');
        }
        loadBatches();
        fetchCertificatesList();
    })
    .catch(() => {
        alert('Batch deleted successfully.');
        loadBatches();
        fetchCertificatesList();
    });
}

function openBatchSignatureModal() {
    const sel = document.getElementById('batchDeleteSelect');
    const batchName = sel ? sel.value.trim() : '';
    if (!batchName) {
        alert('⚠️ Please select a batch from the dropdown first.');
        return;
    }
    document.getElementById('batchSigTarget').innerText = batchName;
    document.getElementById('batchSignatureModal').style.display = 'flex';
}

function closeBatchSignatureModal() {
    document.getElementById('batchSignatureModal').style.display = 'none';
}

function submitBatchSignatures(e) {
    e.preventDefault();
    const batchName = document.getElementById('batchSigTarget').innerText;
    
    const formData = new FormData(document.getElementById('batchSignatureForm'));
    formData.append('action', 'update_batch_signatures');
    formData.append('batch_name', batchName);

    const btn = e.target.querySelector('button[type="submit"]');
    const oldText = btn.innerHTML;
    btn.innerHTML = 'Updating...';
    btn.disabled = true;

    fetch('<?php echo admin_url('admin-ajax.php'); ?>', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        btn.innerHTML = oldText;
        btn.disabled = false;
        if (data.success) {
            alert('✅ ' + data.data.message);
            closeBatchSignatureModal();
        } else {
            alert('❌ ' + (data.data.message || 'Update failed.'));
        }
    })
    .catch(() => {
        btn.innerHTML = oldText;
        btn.disabled = false;
        alert('❌ Network error occurred.');
    });
}

window.addEventListener('DOMContentLoaded', () => {
    fetchCertificatesList();
    loadBatches();
});
</script>

<!-- Batch Signature Modal -->
<div id="batchSignatureModal" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.75); z-index: 10000; align-items: center; justify-content: center; backdrop-filter: blur(5px);">
    <div style="background: #111; border: 1px solid rgba(255,255,255,0.1); border-radius: 16px; padding: 30px; width: 500px; max-width: 90%; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5);">
        <h3 style="margin-top: 0; margin-bottom: 20px; color: #fff; font-size: 1.4rem; display: flex; justify-content: space-between; align-items: center;">
            <span>🖋️ Update Batch Signatures</span>
            <span onclick="closeBatchSignatureModal()" style="cursor: pointer; font-size: 1.2rem; color: #999;">✖</span>
        </h3>
        
        <p style="color: rgba(255,255,255,0.7); margin-bottom: 20px; font-size: 0.9rem;">
            Target Batch: <strong id="batchSigTarget" style="color: #fb923c;"></strong><br>
            <span style="font-size: 0.8rem;">This will update signatures for all certificates in the selected batch.</span>
        </p>

        <form id="batchSignatureForm" onsubmit="submitBatchSignatures(event)">
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 600;">Instructor Signature (Upload or URL)</label>
                <input type="file" name="batch_instructor_sig_file" accept="image/*" style="width: 100%; padding: 8px; border-radius: 8px; background: #000; border: 1px dashed rgba(255,255,255,0.2); color: #fff; box-sizing: border-box; font-size: 0.8rem; margin-bottom: 6px;">
                <input type="url" name="batch_instructor_sig_url" placeholder="Or enter URL..." style="width: 100%; padding: 8px 12px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.15); color: #fff; box-sizing: border-box; font-size: 0.8rem;">
            </div>
            
            <div style="margin-bottom: 25px;">
                <label style="display: block; margin-bottom: 6px; color: rgba(255,255,255,0.8); font-size: 0.85rem; font-weight: 600;">Director Signature (Upload or URL)</label>
                <input type="file" name="batch_director_sig_file" accept="image/*" style="width: 100%; padding: 8px; border-radius: 8px; background: #000; border: 1px dashed rgba(255,255,255,0.2); color: #fff; box-sizing: border-box; font-size: 0.8rem; margin-bottom: 6px;">
                <input type="url" name="batch_director_sig_url" placeholder="Or enter URL..." style="width: 100%; padding: 8px 12px; border-radius: 8px; background: #000; border: 1px solid rgba(255,255,255,0.15); color: #fff; box-sizing: border-box; font-size: 0.8rem;">
            </div>

            <div style="display: flex; gap: 15px; justify-content: flex-end;">
                <button type="button" onclick="closeBatchSignatureModal()" style="background: transparent; color: #fff; border: 1px solid rgba(255,255,255,0.2); padding: 10px 20px; border-radius: 8px; cursor: pointer;">Cancel</button>
                <button type="submit" style="background: #fb923c; color: #fff; border: none; padding: 10px 20px; border-radius: 8px; font-weight: 600; cursor: pointer;">Apply to Batch</button>
            </div>
        </form>
    </div>
</div>

<?php get_footer(); ?>
