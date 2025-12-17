     <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- Footer Section -->
    <footer class="footer-section" style=" padding: 0; border-top: 1px solid #fff;">
        <div class="footer-container" style="max-width: var(--container-max, 1200px); margin: 0 auto; padding: 0 var(--space-md, 24px);">
            <div class="footer-main" style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-start; padding: 56px 0 32px 0; gap: 32px;">
                <!-- Logo & About -->
                <div class="footer-brand" style="flex: 1 1 220px; min-width: 220px; max-width: 320px;">
                    <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 12px;">
                        <img style="height: 50px; width:50px;" src="{{ asset('assets/Images/logosentosa (2).svg') }}" alt="Logo">
                        <span style="font-size: 1.35rem; font-weight: 700; letter-spacing: 1px; color: #fff;">SentosaLettings</span>
                    </div>
                    <div style="color: #fff; font-size: 1rem; line-height: 1.6; max-width: 260px;">Delivering Excellence, Securing Your Investment.</div>
                </div>
                <!-- Discover -->
                <div class="footer-col" style="flex: 1 1 140px; min-width: 140px;">
                    <div class="footer-col-title">Discover</div>
                    <ul>
                        <li><a href="{{ url('/search') }}" class="footer-link">Properties</a></li>
                        <li><a href="https://calendly.com/sentosalettings/new-meeting" class="footer-link">Book Now</a></li>
                        <li><a href="{{ url('/aboutus') }}" class="footer-link">About Us</a></li>
                    </ul>
                </div>
                <!-- Services -->
                <div class="footer-col" style="flex: 1 1 170px; min-width: 170px;">
                    <div class="footer-col-title">Our Services</div>
                    <ul>
                        <li><span class="footer-span">Property Management</span></li>
                        <li><span class="footer-span">Virtual Tours</span></li>
                    </ul>
                </div>
                <!-- Connect -->
                <div class="footer-col" style="flex: 1 1 140px; min-width: 140px;">
                    <div class="footer-col-title">Connect</div>
                    <ul>
                        <li><a href="{{ route('contact.show') }}" class="footer-link">Contact Us</a></li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom" style="border-top: 1px solid #fff; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; padding: 18px 0 10px 0; gap: 12px;">
                <div style="color: #fff; font-size: 0.98rem;">© 2025 SentosaLettings. All Rights Reserved.</div>
            </div>
        </div>
        <style>
            .footer-section {
                font-family: inherit;
                background-color: #4169E1;
            }

            .footer-main {
                border-bottom: 1px solid #fff;
            }

            .footer-col-title {
                font-weight: 700;
                font-size: 1.08rem;
                margin-bottom: 12px;
                color: #fff;
                letter-spacing: 0.5px;
            }

            .footer-span {
                color: #fff;
                text-decoration: none;
                display: block;
                margin-bottom: 10px;
                font-size: 1rem;
                transition: color 0.2s;
            }
            
            .footer-link {
                color: #fff;
                text-decoration: none;
                display: block;
                margin-bottom: 10px;
                font-size: 1rem;
                transition: color 0.2s;
            }

            .footer-link:hover {
                color: var(--color-accent-1);
            }

            .footer-social-link {
                color: #fff;
                transition: color 0.2s;
                display: flex;
                align-items: center;
            }

            .footer-social-link:hover {
                color: var(--color-accent-1);
            }

            @media (max-width: 900px) {
                .footer-main {
                    flex-direction: column;
                    gap: 32px;
                    align-items: flex-start;
                }

                .footer-col,
                .footer-brand {
                    max-width: 100% !important;
                }
            }

            @media (max-width: 600px) {
                .footer-main {
                    padding: 36px 0 18px 0;
                }

                .footer-container {
                    padding: 0 10px;
                }

                .footer-bottom {
                    flex-direction: column;
                    gap: 8px;
                    align-items: flex-start;
                }
            }
        </style>
    </footer>
    </body>
</html>