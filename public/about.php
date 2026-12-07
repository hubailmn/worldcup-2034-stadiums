<?php
require __DIR__ . '/../src/session.php';

$pageTitle = 'About';
require __DIR__ . '/../src/header.php';
?>
    <section>
      <h1>About Us</h1>
      <p>We are students in the Web Development course. We made this website as our team project about the stadiums of the 2034 World Cup in Saudi Arabia.</p>
    </section>

    <section>
      <h2>Team Members</h2>
      <ul>
        <li><b>Aseel Basardah</b> - Site structure, page template, content, images and report</li>
        <li><b>Mohammad Al Hubail</b> - JavaScript & Search</li>
        <li><b>Mohammad Jamal allayl</b> - CSS & Responsive Design</li>
        <li><b>Rashad Abdulkareem Abed</b> - PHP & MySQL</li>
      </ul>
    </section>

    <section>
      <h2>What You Will Find on This Website</h2>
      <ul>
        <li>Information and photos of the 15 proposed World Cup stadiums</li>
        <li>The rounds of the tournament and the rounds of each stadium</li>
        <li>The 5 host cities</li>
        <li>A short audio introduction</li>
      </ul>
    </section>

    <section id="sources">
      <h2>Sources and venue updates</h2>
      <p style="font-weight: bold;">Venue status checked on 7 December 2026. Capacities and match rounds are the figures in the bid.
        The published proposal still lists 15 venues, and several projects are reportedly under review.</p>
      <ul>
        <li><a href="https://saudi2034.com.sa/wp-content/themes/bidding/assets/pdfs/KSA2034_BidBook_Exec-Summary_v19-EN.pdf">Saudi 2034 bid book executive summary</a></li>
        <li><a href="https://saudi2034.com.sa/news-and-assets/">Saudi 2034 stadium images and media</a></li>
        <li><a href="https://www.reuters.com/sports/soccer/saudi-arabia-quietly-shelving-neom-stadium-one-of-2034-world-cup-venues-2026-10-04/">Reuters reporting on NEOM Stadium</a></li>
        <li><a href="https://www.semafor.com/article/10/14/2026/saudi-set-to-drop-plans-for-five-2034-world-cup-stadiums">Semafor reporting on five venues under review</a></li>
        <li><a href="https://www.meed.com/riyadh-moves-king-salman-stadium-works-deadline">MEED reporting on King Salman Stadium tendering</a></li>
        <li><a href="https://guest.meed.com/contractors-submit-world-cup-stadiums-upgrade-works/">MEED reporting on upgrade tenders in Riyadh and Abha</a></li>
        <li><a href="https://www.sbg.com.sa/portfolio/king-fahd-sports-city-kfsc/">King Fahad Sports City redevelopment</a></li>
        <li><a href="https://www.estithmarholding.com/media/read/263">Qiddiya stadium mechanical contract</a></li>
        <li><a href="https://www.jeddahcentral.com/en/news-and-media?category=community-events&amp;category=company-updates&amp;category=project-milestones">Jeddah Central construction updates</a></li>
        <li><a href="https://web2.jeddahcentral.com/en/about-us">Jeddah Central development schedule</a></li>
        <li><a href="https://www.aramcostadium.com/en">Aramco Stadium visitor information and capacity</a></li>
      </ul>
    </section>
<?php require __DIR__ . '/../src/footer.php'; ?>
