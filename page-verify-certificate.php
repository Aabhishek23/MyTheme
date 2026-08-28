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

<link href="https://fonts.googleapis.com/css2?family=Alex+Brush&family=Cinzel:wght@600;700;800;900&family=Cormorant+Garamond:wght@600;700&family=IBM+Plex+Serif:ital,wght@0,400;0,600;1,400&family=Noto+Serif:wght@400;700&family=Source+Sans+3:ital,wght@0,400;0,600;1,400&display=swap" rel="stylesheet">
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>

        <!-- Verified Certificate Display -->
        <div id="verifiedCertificateContainer" style="display: none;">
            <div style="text-align: center; margin-bottom: 25px;">
                <span style="background: rgba(34, 197, 94, 0.15); border: 1px solid rgba(34, 197, 94, 0.4); color: #4ade80; padding: 8px 20px; border-radius: 30px; font-weight: 700; font-size: 0.9rem; display: inline-flex; align-items: center; gap: 8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3"><polyline points="20 6 9 17 4 12"/></svg>
                    VERIFIED AUTHENTIC CERTIFICATE
                </span>
            </div>

            <!-- Responsive Scale Wrapper (Prevents Distortion on Mobile/Tablets) -->
            <div id="certScaleWrapper" style="width: 100%; max-width: 1040px; margin: 0 auto; overflow: hidden; position: relative;">
                <!-- Printable Certificate Canvas (Matching AIMS Certificate.svg: 1040px x 740px) -->
                <div id="printableCertificate" class="cert-canvas" style="background: #ffffff; color: #1a202c; padding: 12px; border: 2px solid #c0392b; position: relative; box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5); width: 1040px; min-width: 1040px; height: 740px; font-family: 'Source Sans 3', sans-serif; box-sizing: border-box; transform-origin: top left;">
                
                <!-- Inner Blue Border Frame (Thick 12px Solid #1a5276) -->
                <div style="border: 12px solid #1a5276; width: 100%; height: 100%; box-sizing: border-box; padding: 15px 30px 10px 30px; display: flex; flex-direction: column; justify-content: space-between; position: relative; background: #ffffff;">
                    
                    <!-- Header Row (Top Aligned to 15px below blue border) -->
                    <div style="display: flex; justify-content: space-between; align-items: flex-start;">
                        
                        <!-- Left Header Group: Logo, CIN, Vertical Line, Company Name & ISO -->
                        <div style="display: flex; align-items: flex-start; gap: 14px;">
                            
                            <!-- Logo Column (Red Triangle Logo & CIN below) -->
                            <div style="display: flex; flex-direction: column; align-items: center; width: 100px;">
                                <!-- Red Triangle Logo (Exact Penpot SVG Specs: x=52..152, y=35..125, height=90px) -->
                                <svg width="100" height="85" viewBox="0 0 100 90" fill="none">
                                    <polygon points="50,5 95,85 5,85" fill="#c0392b" />
                                    <rect x="47" y="38" width="6" height="32" fill="#ffffff" rx="1" />
                                    <polygon points="50,30 47,37 53,37" fill="#ffffff" />
                                </svg>
                                <!-- CIN text centered directly underneath triangle -->
                                <div style="font-size: 0.52rem; color: #777777; white-space: nowrap; margin-top: 1px; font-family: 'Source Sans 3', sans-serif; text-align: center;">
                                    CIN: U73200MP2009PTC021093
                                </div>
                            </div>

                            <!-- Vertical Divider Line (height 90px matching Penpot SVG x=160, y=35..125) -->
                            <div style="width: 2px; height: 90px; background: #1a5276; margin-top: 0; flex-shrink: 0;"></div>

                            <!-- Title Text Column: AIMS (48px / 2.8rem, Blue #1a5276) & INTERACTIVE PVT. LTD. (36px / 2.1rem, #cf7822) -->
                            <div style="display: flex; flex-direction: column; justify-content: flex-start; text-align: left;">
                                <h1 id="certAcademyTitle" style="font-family: 'Noto Serif', serif; font-size: 2.8rem; font-weight: 400; color: #1a5276; margin: 0; line-height: 0.95; letter-spacing: 0.5px;">
                                    AIMS
                                </h1>
                                <div style="font-family: 'Noto Serif', serif; font-size: 2.1rem; font-weight: 400; color: #cf7822; margin-top: 2px; line-height: 1.05; letter-spacing: 0.5px;">
                                    INTERACTIVE PVT. LTD.
                                </div>
                                <div style="font-family: 'Source Sans 3', sans-serif; font-size: 0.68rem; color: #555555; margin-top: 4px; font-weight: 400;">
                                    AN ISO 9001 : 2008 Certified Enterprise
                                </div>
                            </div>
                        </div>

                        <!-- Right Header: Cert No (24px, #830000 with *), CERTIFICATE (36px, #4c4c4c, regular weight), Issued Date (16px, italic) -->
                        <div style="text-align: right; display: flex; flex-direction: column; align-items: flex-end;">
                            <div style="color: #830000; font-weight: 400; font-size: 1.4rem; margin-bottom: 2px; font-family: 'Noto Serif', serif; line-height: 0.95;">
                                Nº <span id="certCode">002447</span>*
                            </div>
                            <div style="font-family: 'Noto Serif', serif; font-weight: 400; font-size: 2.1rem; color: #4c4c4c; letter-spacing: 1px; margin-bottom: 3px; line-height: 1.05;">
                                CERTIFICATE
                            </div>
                            <div style="font-family: 'IBM Plex Serif', serif; font-size: 0.95rem; color: #4c4c4c; font-style: italic; font-weight: 400; line-height: 1;">
                                Issued on : <span id="certIssueDate" style="font-style: italic; font-weight: 400; color: #4c4c4c;">August 21, 2026</span>
                            </div>
                        </div>
                    </div>

                    <!-- Body Content -->
                    <div style="padding: 5px 0;">
                        <p style="font-size: 0.98rem; color: #222222; margin: 0 0 6px; font-family: 'Source Sans 3', sans-serif;">
                            This is to certify that
                        </p>

                        <!-- Student Name with Underline -->
                        <div style="margin-bottom: 10px;">
                            <div id="certRecipientName" style="font-family: 'Cormorant Garamond', 'Alex Brush', serif; font-size: 2.4rem; color: #1a1a1a; font-weight: 700; line-height: 1.1; display: inline-block; text-transform: capitalize;">
                                [Student Name]
                            </div>
                            <div style="height: 1.5px; background: #1a1a1a; width: 60%; max-width: 450px; margin-top: 2px;"></div>
                        </div>

                        <!-- Training Wording -->
                        <div style="font-size: 0.92rem; color: #222222; margin-bottom: 10px; display: flex; align-items: baseline; gap: 8px; flex-wrap: wrap;">
                            <span>successfully completed his / her</span>
                            <div style="text-align: center; display: inline-block;">
                                <span id="certDuration" style="font-family: 'Noto Serif', serif; font-size: 1.3rem; font-weight: 700; color: #222222; padding: 0 10px;">2</span>
                                <div style="height: 1px; background: #1a1a1a; width: 60px; margin: 0 auto;"></div>
                            </div>
                            <span>weeks training on</span>
                        </div>

                        <!-- Course Title with Underline -->
                        <div style="margin-bottom: 12px;">
                            <div id="certCourseTitle" style="font-family: 'Noto Serif', serif; font-size: 1.65rem; font-weight: 700; color: #1a1a1a; letter-spacing: 0.2px;">
                                [Course Name]
                            </div>
                            <div style="height: 1.5px; background: #1a1a1a; width: 85%; max-width: 650px; margin-top: 4px;"></div>
                        </div>

                        <p style="font-size: 0.88rem; color: #333333; margin: 0 0 8px;">
                            During this tenure his/ her contribution towards the training was found to be satisfactory.
                        </p>

                        <!-- Centered Wish Statement -->
                        <p style="font-size: 0.9rem; color: #333333; margin: 10px 0 0; text-align: center; font-family: 'Source Sans 3', sans-serif;">
                            AIMS Interactive wishes All the Best for his/her bright future.
                        </p>
                    </div>

                    <!-- Footer Signatures & Verification Note -->
                    <div>
                        <!-- Signatures Row -->
                        <div style="display: flex; justify-content: space-between; align-items: flex-end; padding: 0 15px; margin-bottom: 10px;">
                            
                            <!-- Left: Tech Assistant -->
                            <div style="text-align: center; width: 200px;">
                                <div id="signatureImgContainer" style="height: 64px; display: flex; align-items: flex-end; justify-content: center; margin-bottom: 4px;">
                                    <span style="font-family: 'Alex Brush', cursive; font-size: 2.1rem; color: #1a1a1a; transform: rotate(-3deg);">Abhishek</span>
                                </div>
                                <div style="height: 1.5px; background: #1a1a1a; width: 100%; margin-bottom: 4px;"></div>
                                <strong id="certInstructorName" style="display: block; font-family: 'IBM Plex Serif', serif; font-size: 0.92rem; color: #535353; font-weight: 400;">Tech. Assistant</strong>
                                <span style="font-family: 'IBM Plex Serif', serif; font-size: 0.7rem; color: #555555; font-style: italic; display: block;">AIMS Interactive Pvt. Ltd.</span>
                            </div>

                            <!-- Right: Director -->
                            <div style="text-align: center; width: 200px;">
                                <div id="directorSigContainer" style="height: 64px; display: flex; align-items: flex-end; justify-content: center; margin-bottom: 4px;">
                                    <span style="font-family: 'Alex Brush', cursive; font-size: 2.1rem; color: #1a1a1a; transform: rotate(-2deg);">Director Sign</span>
                                </div>
                                <div style="height: 1.5px; background: #1a1a1a; width: 100%; margin-bottom: 4px;"></div>
                                <strong id="certDirectorName" style="display: block; font-family: 'IBM Plex Serif', serif; font-size: 0.92rem; color: #535353; font-weight: 400;">Director</strong>
                                <span style="font-family: 'IBM Plex Serif', serif; font-size: 0.7rem; color: #555555; font-style: italic; display: block;">AIMS Interactive Pvt. Ltd.</span>
                            </div>
                        </div>

                        <!-- Bottom Verification Note (Aligned to bottom of inner blue frame) -->
                        <div style="border-top: 1px solid #e0e0e0; padding-top: 6px; font-size: 0.65rem; color: #555555; text-align: center; line-height: 1.4; letter-spacing: 0.1px;">
                            <div style="font-style: italic; margin-bottom: 1px;">
                                *Authenticity of this certificate can be verified at our Head Office or online through <a href="https://www.aimsint.in" target="_blank" style="color: #1a5276; font-weight: 600; text-decoration: none;">www.aimsint.in</a>.
                            </div>
                            <div style="font-weight: 600; color: #333333;">
                                Head Office: <strong>AIMS Interactive Pvt. Ltd.</strong>, Wright Town, Jabalpur <span style="color: #999999; margin: 0 4px;">|</span> Ph.: <strong>0761-4045674</strong>
                            </div>
                        </div>
                    </div>

                </div>
            </div>

            </div>

            <!-- Action Buttons: Download PDF & Share -->
            <div style="display: flex; justify-content: center; gap: 15px; margin-top: 35px; flex-wrap: wrap;">
                <button id="downloadPdfBtn" onclick="downloadCertificatePDF()" style="background: linear-gradient(135deg, #6366f1 0%, #4f46e5 100%); color: #fff; padding: 14px 28px; border-radius: 12px; font-weight: 800; border: none; cursor: pointer; display: flex; align-items: center; gap: 8px; box-shadow: 0 10px 25px rgba(99, 102, 241, 0.4);">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    Download Certificate PDF
                </button>
                <button onclick="copyVerificationLink()" style="background: rgba(255,255,255,0.1); color: #fff; padding: 14px 28px; border-radius: 12px; font-weight: 700; border: 1px solid rgba(255,255,255,0.2); cursor: pointer; display: flex; align-items: center; gap: 8px;">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M10 13a5 5 0 0 0 7.54.54l3-3a5 5 0 0 0-7.07-7.07l-1.72 1.71"/><path d="M14 11a5 5 0 0 0-7.54-.54l-3 3a5 5 0 0 0 7.07 7.07l1.71-1.71"/></svg>
                    Copy Direct Share Link
                </button>
            </div>

            <!-- Divider -->
            <div style="display: flex; align-items: center; justify-content: center; gap: 12px; margin-top: 18px; margin-bottom: 4px;">
                <div style="height: 1px; width: 80px; background: rgba(255,255,255,0.15);"></div>
                <span style="color: rgba(255,255,255,0.35); font-size: 0.75rem; letter-spacing: 1px; text-transform: uppercase;">or</span>
                <div style="height: 1px; width: 80px; background: rgba(255,255,255,0.15);"></div>
            </div>

            <!-- Print Button — Separate -->
            <div style="display: flex; justify-content: center; margin-top: 4px;">
                <button onclick="window.print()" style="background: transparent; color: rgba(255,255,255,0.55); padding: 10px 22px; border-radius: 10px; font-weight: 600; border: 1px dashed rgba(255,255,255,0.25); cursor: pointer; display: flex; align-items: center; gap: 7px; font-size: 0.88rem; transition: all 0.2s;" onmouseover="this.style.background='rgba(34,197,94,0.12)';this.style.color='#4ade80';this.style.borderColor='rgba(34,197,94,0.4)';" onmouseout="this.style.background='transparent';this.style.color='rgba(255,255,255,0.55)';this.style.borderColor='rgba(255,255,255,0.25)';">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="6 9 6 2 18 2 18 9"/><path d="M6 18H4a2 2 0 0 1-2-2v-5a2 2 0 0 1 2-2h16a2 2 0 0 1 2 2v5a2 2 0 0 1-2 2h-2"/><rect x="6" y="14" width="12" height="8"/></svg>
                    Print Certificate
                </button>
            </div>
        </div>

    </div>
</main>

<style>
/* Print Styles — Single Page A4 Landscape Certificate */
@media print {
    @page {
        size: A4 landscape;
        margin: 0;
    }

    /* Force page to one landscape page only */
    html, body {
        background: #fff !important;
        margin: 0 !important;
        padding: 0 !important;
        width: 297mm !important;
        height: 210mm !important;
        overflow: hidden !important;
    }

    /* CRITICAL: Reset main padding — was 100px top + 140px bottom = 240px extra! */
    main.page-verify-cert {
        padding: 0 !important;
        margin: 0 !important;
        min-height: unset !important;
        background: #fff !important;
    }

    /* Hide every direct child of body */
    body > * { display: none !important; }

    /* Show only main */
    body > main { display: block !important; }

    /* Hide everything inside main */
    main > * { display: none !important; }
    main > .container { display: block !important; padding: 0 !important; margin: 0 !important; max-width: 100% !important; }

    /* Hide everything inside container */
    .container > * { display: none !important; }

    /* Show only the verified certificate container */
    #verifiedCertificateContainer {
        display: block !important;
        margin: 0 !important;
        padding: 0 !important;
    }

    /* Hide verified badge & action buttons inside container */
    #verifiedCertificateContainer > div:first-child,
    #verifiedCertificateContainer > div:last-child {
        display: none !important;
    }

    /* Scale wrapper — fill full page, no transform */
    #certScaleWrapper {
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        width: 297mm !important;
        height: 210mm !important;
        max-width: 297mm !important;
        margin: 0 !important;
        padding: 0 !important;
        overflow: hidden !important;
        transform: none !important;
        background: #ffffff !important;
    }

    /* The certificate itself — scale UP to fill page (1040x740 → 1122x794 at 96dpi) */
    #printableCertificate {
        display: block !important;
        width: 1040px !important;
        min-width: 1040px !important;
        height: 740px !important;
        flex-shrink: 0 !important;
        margin: 0 !important;
        padding: 12px !important;
        box-sizing: border-box !important;
        transform: scale(1.073) !important;
        transform-origin: center !important;
        box-shadow: none !important;
        border: 6px solid #c0392b !important;
        overflow: visible !important;
        background: #fff !important;
        page-break-inside: avoid !important;
    }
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
            if (document.getElementById('certAcademyTitle')) {
                document.getElementById('certAcademyTitle').innerText = 'AIMS';
            }
            document.getElementById('certRecipientName').innerText = cert.student_name;
            document.getElementById('certCourseTitle').innerText = cert.course_name;
            document.getElementById('certIssueDate').innerText = cert.issue_date;
            document.getElementById('certCode').innerText = cert.certificate_no;

            // Intelligently parse duration (weeks) from grade field
            if (cert.grade) {
                const weekMatch = cert.grade.match(/(\d+)\s*week/i);
                if (weekMatch) {
                    document.getElementById('certDuration').innerText = weekMatch[1];
                } else {
                    const num = parseInt(cert.grade.replace(/[^0-9]/g, ''), 10);
                    if (num > 0 && num <= 52) {
                        document.getElementById('certDuration').innerText = num;
                    } else {
                        document.getElementById('certDuration').innerText = '2';
                    }
                }
            } else {
                document.getElementById('certDuration').innerText = '2';
            }

            // Instructor & Director Names
            if (cert.instructor) document.getElementById('certInstructorName').innerText = cert.instructor;
            if (cert.director) document.getElementById('certDirectorName').innerText = cert.director;

            // Signature & Seal Image Overrides
            if (cert.signature_url) {
                const sigStyle = 'max-height: 64px; max-width: 180px; height: auto; width: auto; display: block; margin: 0 auto;';
                document.getElementById('signatureImgContainer').innerHTML = `<img src="${cert.signature_url}" style="${sigStyle}">`;
                document.getElementById('directorSigContainer').innerHTML = `<img src="${cert.signature_url}" style="${sigStyle}">`;
            }
            if (cert.seal_url && document.getElementById('sealBadge')) {
                document.getElementById('sealBadge').innerHTML = `<img src="${cert.seal_url}" style="width: 100%; height: 100%; object-fit: contain; border-radius: 50%;">`;
            }

            container.style.display = 'block';
            resizeCertificatePreview();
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

function resizeCertificatePreview() {
    const canvas = document.getElementById('printableCertificate');
    const wrapper = document.getElementById('certScaleWrapper');
    if (!canvas || !wrapper) return;

    canvas.style.transform = 'none';
    wrapper.style.width = '100%';
    wrapper.style.height = 'auto';

    const parentWidth = wrapper.parentElement ? wrapper.parentElement.clientWidth : window.innerWidth;
    const availWidth = Math.min(1040, parentWidth);
    const scale = availWidth / 1040;

    if (scale < 0.999) {
        canvas.style.transform = `scale(${scale})`;
        canvas.style.transformOrigin = 'top left';
        wrapper.style.width = `${1040 * scale}px`;
        wrapper.style.height = `${740 * scale}px`;
    } else {
        canvas.style.transform = 'none';
        wrapper.style.width = '100%';
        wrapper.style.height = 'auto';
    }
}

window.addEventListener('resize', resizeCertificatePreview);

function downloadCertificatePDF() {
    const element = document.getElementById('printableCertificate');
    const wrapper = document.getElementById('certScaleWrapper');
    const certCode = document.getElementById('certCode').innerText || 'certificate';
    
    if (typeof html2canvas === 'undefined' || !window.jspdf) {
        window.print();
        return;
    }

    const btn = document.getElementById('downloadPdfBtn');
    const origHtml = btn ? btn.innerHTML : '';
    if (btn) {
        btn.disabled = true;
        btn.innerHTML = '<svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg> Generating PDF...';
    }

    const origTransform = element ? element.style.transform : '';
    const origWrapWidth = wrapper ? wrapper.style.width : '';
    const origWrapHeight = wrapper ? wrapper.style.height : '';

    if (element) element.style.transform = 'none';
    if (wrapper) {
        wrapper.style.width = '1040px';
        wrapper.style.height = '740px';
    }

    // Render high resolution canvas from unscaled 1040x740 DOM
    html2canvas(element, {
        scale: 2,
        useCORS: true,
        allowTaint: true,
        backgroundColor: '#ffffff',
        logging: false,
        width: 1040,
        height: 740
    }).then(canvas => {
        if (element) element.style.transform = origTransform;
        if (wrapper) {
            wrapper.style.width = origWrapWidth;
            wrapper.style.height = origWrapHeight;
        }
        resizeCertificatePreview();

        const imgData = canvas.toDataURL('image/jpeg', 0.98);
        const { jsPDF } = window.jspdf;
        
        const pdf = new jsPDF({
            orientation: 'landscape',
            unit: 'mm',
            format: 'a4',
            compress: true
        });

        pdf.addImage(imgData, 'JPEG', 0, 0, 297, 210);
        pdf.save(`AIMS_Certificate_${certCode}.pdf`);

        if (btn) {
            btn.disabled = false;
            btn.innerHTML = origHtml;
        }
    }).catch(err => {
        if (element) element.style.transform = origTransform;
        if (wrapper) {
            wrapper.style.width = origWrapWidth;
            wrapper.style.height = origWrapHeight;
        }
        resizeCertificatePreview();
        console.error('PDF export error:', err);
        if (btn) {
            btn.disabled = false;
            btn.innerHTML = origHtml;
        }
        window.print();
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
