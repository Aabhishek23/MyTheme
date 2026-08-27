<?php 
/**
 * Template Name: Certificate Verification
 */
get_header(); 
?>

<main class="page-verify-cert" style="background: #09090b; min-height: 100vh; padding: 100px 0 140px; color: #fff; font-family: system-ui, -apple-system, sans-serif;">
    <div class="container" style="max-width: 1000px; margin: 0 auto; padding: 0 20px;">
        
        <!-- Header Title Section -->
        <div style="text-align: center; margin-bottom: 50px;">
            <div style="display: inline-flex; align-items: center; gap: 8px; background: rgba(99, 102, 241, 0.1); border: 1px solid rgba(99, 102, 241, 0.3); padding: 8px 18px; border-radius: 30px; color: #818cf8; font-size: 0.85rem; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 15px;">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/><polyline points="9 11 12 14 22 4"/></svg>
                Official Verification Portal
            </div>
            <h1 style="font-size: 2.8rem; font-weight: 800; margin-bottom: 12px; letter-spacing: -1.5px; color: #fff;">
                Certificate <span style="background: linear-gradient(135deg, #818cf8 0%, #c084fc 100%); -webkit-background-clip: text; -webkit-text-fill-color: transparent;">Verification</span>
            </h1>
            <p style="color: rgba(255,255,255,0.6); max-width: 550px; margin: 0 auto; font-size: 1.05rem; line-height: 1.6;">
                Verify the authenticity of diplomas and certificates issued by <strong>AIPL Tech Academy</strong>.
            </p>
        </div>

        <!-- Verification Form (Matching Sketch 1 Wireframe) -->
        <div class="cert-search-card" style="background: rgba(255,255,255,0.03); border: 1px solid rgba(255,255,255,0.1); padding: 35px; border-radius: 24px; backdrop-filter: blur(20px); max-width: 650px; margin: 0 auto 50px; box-shadow: 0 20px 40px rgba(0,0,0,0.4);">
            <form id="certVerifyForm" onsubmit="event.preventDefault(); runCertificateVerification();">
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: rgba(255,255,255,0.8); font-size: 0.9rem;">
                        Candidate / Student Name
                    </label>
                    <input type="text" id="cert_student_name" placeholder="Enter Full Name (e.g. Abhishek Parochi)" style="width: 100%; padding: 14px 18px; border-radius: 12px; background: #000; border: 1px solid rgba(255,255,255,0.15); color: #fff; font-size: 1rem; outline: none; transition: border-color 0.3s;" onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='rgba(255,255,255,0.15)'">
                </div>

                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: rgba(255,255,255,0.8); font-size: 0.9rem;">
                        Certificate No. <span style="color: #ef4444;">*</span>
                    </label>
                    <input type="text" id="cert_number" required placeholder="Enter Certificate Code (e.g. AIPL-2026-101)" style="width: 100%; padding: 14px 18px; border-radius: 12px; background: #000; border: 1px solid rgba(255,255,255,0.15); color: #fff; font-size: 1rem; outline: none; transition: border-color 0.3s;" onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='rgba(255,255,255,0.15)'">
                </div>

                <div style="margin-bottom: 30px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 600; color: rgba(255,255,255,0.8); font-size: 0.9rem;">
                        Issued Date
                    </label>
                    <input type="date" id="cert_issue_date" style="width: 100%; padding: 14px 18px; border-radius: 12px; background: #000; border: 1px solid rgba(255,255,255,0.15); color: #fff; font-size: 1rem; outline: none; transition: border-color 0.3s;" onfocus="this.style.borderColor='#6366f1'" onblur="this.style.borderColor='rgba(255,255,255,0.15)'">
                </div>

                <button type="submit" id="verifyBtn" style="width: 100%; background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); color: #fff; padding: 16px; border-radius: 12px; font-weight: 800; font-size: 1.05rem; border: none; cursor: pointer; display: flex; align-items: center; justify-content: center; gap: 10px; box-shadow: 0 10px 25px rgba(99, 102, 241, 0.4); transition: transform 0.2s, box-shadow 0.2s;" onmouseover="this.style.transform='translateY(-2px)'" onmouseout="this.style.transform='translateY(0)'">
                    <span>Verify Certificate</span>
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </button>
            </form>

            <div id="verifyMessage" style="display: none; margin-top: 20px; padding: 15px; border-radius: 12px; font-size: 0.95rem; text-align: center;"></div>
        </div>

<link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Cinzel:wght@600;700;800;900&family=Montserrat:ital,wght@0,400;0,500;0,600;0,700;1,400&display=swap" rel="stylesheet">

        <!-- Verified Certificate Display -->
        <div id="verifiedCertificateContainer" style="display: none;">
            <div style="text-align: center; margin-bottom: 25px;">
                <span style="background: rgba(34, 197, 94, 0.15); border: 1px solid rgba(34, 197, 94, 0.4); color: #4ade80; padding: 8px 20px; border-radius: 30px; font-weight: 700; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                    VERIFIED AUTHENTIC CERTIFICATE
                </span>
            </div>

            <!-- Printable Certificate Canvas (AIMS Interactive Pvt. Ltd. Official Format) -->
            <div id="printableCertificate" class="cert-canvas" style="background: #fffefb; color: #1e293b; padding: 40px; border-radius: 4px; border: 4px solid #1e3a8a; outline: 2px solid #1e3a8a; outline-offset: -12px; position: relative; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); max-width: 900px; margin: 0 auto; font-family: 'Montserrat', sans-serif;">
                
                <!-- Top Header: Logo (Left), Company Title (Center), Cert Code & Date (Right) -->
                <div style="display: flex; justify-content: space-between; align-items: flex-start; margin-bottom: 25px; padding-bottom: 15px; border-bottom: 2px solid #1e3a8a;">
                    
                    <!-- Left: Logo & CIN -->
                    <div style="width: 28%; text-align: left;">
                        <div style="font-size: 0.65rem; color: #64748b; font-weight: 600; margin-bottom: 4px; letter-spacing: 0.5px;">CIN : U72200MP2008PTC0214851</div>
                        <div style="display: flex; align-items: center; gap: 8px;">
                            <svg width="45" height="45" viewBox="0 0 100 100" fill="none">
                                <polygon points="50,10 90,90 10,90" fill="#dc2626" />
                                <text x="50" y="70" font-size="40" font-weight="bold" fill="#ffffff" text-anchor="middle">i</text>
                            </svg>
                        </div>
                    </div>

                    <!-- Center: Company Title & ISO Tagline -->
                    <div style="width: 44%; text-align: center;">
                        <h1 id="certAcademyTitle" style="font-family: 'Cinzel', serif; font-size: 1.7rem; font-weight: 900; color: #1e3a8a; margin: 0 0 4px; letter-spacing: 1px; text-transform: uppercase; line-height: 1.2;">
                            AIMS INTERACTIVE PVT. LTD.
                        </h1>
                        <p style="margin: 0; font-size: 0.8rem; color: #92400e; font-weight: 700; letter-spacing: 1px;">
                            AN ISO 9001 : 2008 Certified Enterprise
                        </p>
                    </div>

                    <!-- Right: Cert Serial No, Title, Date -->
                    <div style="width: 28%; text-align: right; font-family: 'Times New Roman', Georgia, serif;">
                        <div style="color: #991b1b; font-weight: 800; font-size: 1.15rem; margin-bottom: 2px;">
                            Nº <span id="certCode">002447</span>
                        </div>
                        <div style="font-family: 'Cinzel', serif; font-weight: 800; font-size: 1.1rem; color: #1e3a8a; letter-spacing: 2px; margin-bottom: 4px;">
                            CERTIFICATE
                        </div>
                        <div style="font-size: 0.85rem; color: #475569;">
                            Issued on : <strong id="certIssueDate" style="border-bottom: 1px solid #1e293b; padding-bottom: 1px; color: #0f172a;">[Date]</strong>
                        </div>
                    </div>
                </div>

                <!-- Statement & Body -->
                <div style="text-align: center; padding: 10px 20px 20px;">
                    <p style="font-size: 1.1rem; color: #334155; margin-bottom: 20px; font-style: italic; font-family: 'Georgia', serif;">
                        This is to certify that
                    </p>

                    <div id="certRecipientName" style="font-family: 'Alex Brush', 'Great Vibes', cursive; font-size: 3.2rem; color: #0f172a; margin: 0 auto 15px; padding: 0 20px 5px; border-bottom: 1.5px dashed #94a3b8; display: inline-block; min-width: 320px; line-height: 1.1;">
                        [Student Name]
                    </div>

                    <div style="font-size: 1.05rem; color: #1e293b; line-height: 2.2; margin-bottom: 15px;">
                        successfully completed his / her 
                        <span id="certDuration" style="font-weight: 800; font-size: 1.2rem; border-bottom: 1.5px solid #0f172a; padding: 0 15px; margin: 0 4px; display: inline-block; min-width: 40px; color: #0f172a;">2</span> 
                        weeks training on
                        <div id="certCourseTitle" style="font-family: 'Cinzel', Georgia, serif; font-size: 1.5rem; font-weight: 800; color: #1e3a8a; margin: 10px 0; letter-spacing: 0.5px;">
                            [Course Name]
                        </div>
                    </div>

                    <p style="font-size: 0.98rem; color: #334155; line-height: 1.7; max-width: 750px; margin: 0 auto 10px;">
                        During this tenure his/her contribution towards the training was found to be satisfactory.
                    </p>

                    <p style="font-size: 1rem; color: #1e3a8a; font-weight: 700; font-style: italic; margin: 0;">
                        AIMS Interactive wishes All the Best for his/her bright future.
                    </p>
                </div>

                <!-- Bottom Footer: Left Signature (Tech Assistant), Center Stamp, Right Signature (Director) -->
                <div style="display: flex; justify-content: space-between; align-items: flex-end; margin-top: 25px; padding-top: 15px; position: relative;">
                    
                    <!-- Left: Tech. Assistant -->
                    <div style="width: 30%; text-align: center;">
                        <div id="signatureImgContainer" style="height: 50px; display: flex; align-items: flex-end; justify-content: center; margin-bottom: 5px;">
                            <span style="font-family: 'Alex Brush', cursive; font-size: 2.2rem; color: #0f172a; transform: rotate(-3deg);">Abhishek</span>
                        </div>
                        <div style="border-top: 1.5px solid #1e293b; padding-top: 5px; width: 180px; margin: 0 auto;">
                            <strong id="certInstructorName" style="display: block; font-size: 0.9rem; color: #0f172a; font-weight: 700;">Tech. Assistant</strong>
                            <span style="font-size: 0.78rem; color: #64748b;">AIMS Interactive Pvt. Ltd.</span>
                        </div>
                    </div>

                    <!-- Center: Official Circular Blue Ink Rubber Stamp -->
                    <div style="width: 40%; text-align: center;">
                        <div id="sealBadge" style="width: 105px; height: 105px; margin: 0 auto; border: 3px double #1d4ed8; border-radius: 50%; display: flex; align-items: center; justify-content: center; color: #1d4ed8; font-weight: 800; font-size: 0.65rem; text-transform: uppercase; padding: 4px; box-shadow: inset 0 0 0 2px #1d4ed8, 0 4px 10px rgba(29, 78, 216, 0.15); transform: rotate(-5deg); position: relative; background: rgba(239, 246, 255, 0.4);">
                            <div style="width: 100%; height: 100%; border: 1.5px solid #1d4ed8; border-radius: 50%; display: flex; flex-direction: column; align-items: center; justify-content: center; position: relative;">
                                <svg width="100%" height="100%" viewBox="0 0 100 100" style="position: absolute; inset: 0;">
                                    <path id="circlePath" d="M 50, 50 m -37, 0 a 37,37 0 1,1 74,0 a 37,37 0 1,1 -74,0" fill="none" />
                                    <text font-size="8.5" font-weight="bold" fill="#1d4ed8" letter-spacing="1">
                                        <textPath href="#circlePath" startOffset="50%" text-anchor="middle">
                                            AIMS INTERACTIVE PVT. LTD.
                                        </textPath>
                                    </text>
                                </svg>
                                <div style="font-size: 1.2rem; line-height: 1;">✦</div>
                                <div style="font-size: 0.6rem; font-weight: 900; letter-spacing: 0.5px;">SEAL</div>
                            </div>
                        </div>
                    </div>

                    <!-- Right: Director -->
                    <div style="width: 30%; text-align: center;">
                        <div id="directorSigContainer" style="height: 50px; display: flex; align-items: flex-end; justify-content: center; margin-bottom: 5px;">
                            <span style="font-family: 'Alex Brush', cursive; font-size: 2.2rem; color: #0f172a; transform: rotate(-2deg);">Director Sign</span>
                        </div>
                        <div style="border-top: 1.5px solid #1e293b; padding-top: 5px; width: 180px; margin: 0 auto;">
                            <strong id="certDirectorName" style="display: block; font-size: 0.9rem; color: #0f172a; font-weight: 700;">Director</strong>
                            <span style="font-size: 0.78rem; color: #64748b;">AIMS Interactive Pvt. Ltd.</span>
                        </div>
                    </div>

                </div>

                <!-- Bottom Verification Note (With www.aimsint.in) -->
                <div style="margin-top: 25px; border-top: 1px solid #e2e8f0; padding-top: 10px; font-size: 0.72rem; color: #64748b; text-align: center; letter-spacing: 0.2px;">
                    *Authenticity of this certificate can be verified at Head Office : AIMS Interactive Pvt. Ltd., Wright Town, Jabalpur Ph. : 0761-4045674 <strong style="color: #1e3a8a;">www.aimsint.in</strong>
                </div>

            </div>

            <!-- Action Buttons: Print, Download & Share -->
            <div style="display: flex; justify-content: center; gap: 15px; margin-top: 35px;">
                <button onclick="window.print()" style="background: #22c55e; color: #fff; padding: 14px 28px; border-radius: 12px; font-weight: 700; border: none; cursor: pointer; display: flex; align-items: center; gap: 8px; box-shadow: 0 10px 20px rgba(34, 197, 94, 0.3);">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                    Print / Save Certificate PDF
                </button>
                <button onclick="copyVerificationLink()" style="background: rgba(255,255,255,0.1); color: #fff; padding: 14px 28px; border-radius: 12px; font-weight: 700; border: 1px solid rgba(255,255,255,0.2); cursor: pointer; display: flex; align-items: center; gap: 8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                    Copy Direct Share Link
                </button>
            </div>
        </div>

    </div>
</main>

<style>
/* Print Styles for Certificate Output */
@media print {
    body * { visibility: hidden; }
    .main-header, footer, .cert-search-card, #verifyBtn, .header-right-actions, button { display: none !important; }
    #verifiedCertificateContainer, #printableCertificate, #printableCertificate * { visibility: visible; }
    #verifiedCertificateContainer { position: absolute; left: 0; top: 0; width: 100%; }
    #printableCertificate { box-shadow: none !important; border: 3px solid #1e3a8a !important; width: 100% !important; max-width: 100% !important; margin: 0 !important; }
}
</style>

<script>
function runCertificateVerification() {
    const certNo = document.getElementById('cert_number').value.trim();
    const studentName = document.getElementById('cert_student_name').value.trim();
    const issueDate = document.getElementById('cert_issue_date').value;
    const msgDiv = document.getElementById('verifyMessage');
    const verifyBtn = document.getElementById('verifyBtn');
    const container = document.getElementById('verifiedCertificateContainer');

    if (!certNo) {
        msgDiv.style.display = 'block';
        msgDiv.style.background = 'rgba(239, 68, 68, 0.15)';
        msgDiv.style.color = '#ef4444';
        msgDiv.innerHTML = 'Please enter a Certificate Number to verify.';
        return;
    }

    verifyBtn.disabled = true;
    verifyBtn.innerHTML = '<span>Verifying Record...</span>';
    msgDiv.style.display = 'none';

    const formData = new FormData();
    formData.append('action', 'verify_certificate');
    formData.append('certificate_no', certNo);
    formData.append('student_name', studentName);
    formData.append('issue_date', issueDate);

    fetch('<?php echo admin_url("admin-ajax.php"); ?>', {
        method: 'POST',
        body: formData
    })
    .then(res => res.json())
    .then(data => {
        verifyBtn.disabled = false;
        verifyBtn.innerHTML = '<span>Verify Certificate</span><svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>';

        if (data.success && data.data.verified) {
            const cert = data.data;
            if (cert.academy_name) document.getElementById('certAcademyTitle').innerText = cert.academy_name;
            document.getElementById('certRecipientName').innerText = cert.student_name;
            document.getElementById('certCourseTitle').innerText = cert.course_name;
            document.getElementById('certIssueDate').innerText = cert.issue_date;
            document.getElementById('certCode').innerText = cert.certificate_no;

            // Duration check from grade or fallback
            if (cert.grade) {
                const num = cert.grade.replace(/[^0-9]/g, '');
                if (num) document.getElementById('certDuration').innerText = num;
            }

            // Instructor & Director Names
            if (cert.instructor) document.getElementById('certInstructorName').innerText = cert.instructor;
            if (cert.director) document.getElementById('certDirectorName').innerText = cert.director;

            // Signature & Seal Image Overrides
            if (cert.signature_url) {
                document.getElementById('signatureImgContainer').innerHTML = `<img src="${cert.signature_url}" style="max-height: 50px; object-fit: contain;">`;
            }
            if (cert.seal_url) {
                document.getElementById('sealBadge').innerHTML = `<img src="${cert.seal_url}" style="width: 100%; height: 100%; object-fit: contain; border-radius: 50%;">`;
            }

            container.style.display = 'block';
            container.scrollIntoView({ behavior: 'smooth', block: 'start' });
        } else {
            container.style.display = 'none';
            msgDiv.style.display = 'block';
            msgDiv.style.background = 'rgba(239, 68, 68, 0.15)';
            msgDiv.style.color = '#ef4444';
            msgDiv.style.border = '1px solid rgba(239, 68, 68, 0.3)';
            msgDiv.innerHTML = data.data ? data.data.message : 'Invalid certificate details. Please check your input.';
        }
    })
    .catch(err => {
        verifyBtn.disabled = false;
        verifyBtn.innerHTML = '<span>Verify Certificate</span>';
        msgDiv.style.display = 'block';
        msgDiv.style.background = 'rgba(239, 68, 68, 0.15)';
        msgDiv.style.color = '#ef4444';
        msgDiv.innerHTML = 'Network error occurred. Please try again.';
    });
}

function copyVerificationLink() {
    const certNo = document.getElementById('cert_number').value.trim();
    if (!certNo) return;
    const shareUrl = window.location.origin + window.location.pathname + '?cert_no=' + encodeURIComponent(certNo);
    navigator.clipboard.writeText(shareUrl).then(() => {
        alert('Verification direct link copied to clipboard:\n' + shareUrl);
    });
}

// Auto-lookup if URL parameter present
window.addEventListener('DOMContentLoaded', () => {
    const urlParams = new URLSearchParams(window.location.search);
    const certNoParam = urlParams.get('cert_no') || urlParams.get('code');
    if (certNoParam) {
        document.getElementById('cert_number').value = certNoParam;
        runCertificateVerification();
    }
});
</script>

<?php get_footer(); ?>
