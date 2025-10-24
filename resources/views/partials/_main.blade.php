<div class="cv-main">
    
    <div class="main-header">
        <h1>SITI NUR HOLIFA</h1>
        <p>Information System Student</p>
    </div>

    <div class="main-section">
        <h2>Work Experience</h2>
        
        {{-- 3. WAJIB FITUR: Component --}}
        {{-- Kita panggil component 'timeline-item' --}}
        
        <x-timeline-item 
            date="2020"
            title="Freelance Web Developer">
            
            {{-- Konten di dalam sini akan masuk ke $slot --}}
            <ul>
                <li>Developed and maintained websites for local businesses, improving user experience and performance.</li>
                <li>Worked on front-end and back-end development using tools like HTML, CSS, JavaScript, and SQL.</li>
            </ul>
        </x-timeline-item>
        
    </div>

    <div class="main-section">
        <h2>Extracurricular Activities</h2>

        <x-timeline-item 
            date="2023 - 2024"
            title="Modeling, UKM Campoerseni UTY"
            subtitle="Vice Chairperson of the Modeling Division (2024/2025)">
            
            <ul>
                <li>Conducted weekly training sessions to develop modeling skills among members.</li>
                <li>Led the modeling division's activities and events, ensuring smooth execution of projects.</li>
                <li>Coordinated with other divisions for successful collaborations.</li>
            </ul>
        </x-timeline-item>

        <x-timeline-item 
            date="2023"
            title="Best Photoshoot Modeling Awards 2023">
            
            <ul>
                <li>Awarded Best Photoshoot Modeling for outstanding performance and professionalism in the field of modeling.</li>
            </ul>
        </x-timeline-item>

        <x-timeline-item 
            date="2023 - NOW"
            title="Internship at Himpunan Mahasiswa Sistem Informasi, UTY"
            subtitle="Member of the Organization (Treasurer, Content Creation, and Budget Planning)">
            
            <ul>
                <li>Managed the budget and financial planning of activities, ensuring all expenses were tracked and accounted for.</li>
                <li>Created engaging content for the organization's social media platforms to increase visibility and engagement.</li>
                <li>Developed and managed the budget for internal projects and events, ensuring resources were effectively allocated.</li>
            </ul>
        </x-timeline-item>

    </div>

</div>