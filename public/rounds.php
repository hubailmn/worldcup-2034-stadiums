<?php
require __DIR__ . '/../src/session.php';
require __DIR__ . '/../src/config.php';

$stadiums = $mysqli->query('SELECT id, name, city, rounds FROM stadiums ORDER BY id');
$pageTitle = 'Tournament rounds';
require __DIR__ . '/../src/header.php';
?>
    <section>
      <h1>Tournament Rounds</h1>
      <p>The 2034 World Cup will have 48 teams and 104 matches. The teams play in groups first, and then the knockout rounds start. In the knockout rounds the team that loses goes home.</p>
    </section>

    <section>
      <h2>Order of the Rounds</h2>
      <ol>
        <li>Group stage</li>
        <li>Round of 32</li>
        <li>Round of 16</li>
        <li>Quarter-finals</li>
        <li>Semi-finals</li>
        <li>Third-place match</li>
        <li>Final</li>
      </ol>
    </section>

    <section>
      <h2>Rounds of the Tournament</h2>
      <div class="table-box">
        <table>
          <caption>Table 1: Number of teams and matches in each round</caption>
          <thead>
            <tr>
              <th>Round</th>
              <th>Teams</th>
              <th>Matches</th>
            </tr>
          </thead>
          <tbody>
            <tr>
              <td>Group stage</td>
              <td>48</td>
              <td>72</td>
            </tr>
            <tr>
              <td>Round of 32</td>
              <td>32</td>
              <td>16</td>
            </tr>
            <tr>
              <td>Round of 16</td>
              <td>16</td>
              <td>8</td>
            </tr>
            <tr>
              <td>Quarter-finals</td>
              <td>8</td>
              <td>4</td>
            </tr>
            <tr>
              <td>Semi-finals</td>
              <td>4</td>
              <td>2</td>
            </tr>
            <tr>
              <td>Third-place match</td>
              <td>2</td>
              <td>1</td>
            </tr>
            <tr>
              <td>Final</td>
              <td>2</td>
              <td>1</td>
            </tr>
          </tbody>
          <tfoot>
            <tr>
              <td>Total</td>
              <td>48</td>
              <td>104</td>
            </tr>
          </tfoot>
        </table>
      </div>
    </section>

    <section>
      <h2>Stadiums and Their Rounds</h2>
      <div class="table-box">
        <table>
          <caption>Table 2: Proposed rounds for each stadium</caption>
          <thead>
            <tr>
              <th>No.</th>
              <th>Stadium</th>
              <th>City</th>
              <th>Rounds</th>
            </tr>
          </thead>
          <tbody>
            <?php while ($stadium = $stadiums->fetch_assoc()) { ?>
              <tr>
                <td><?= $stadium['id'] ?></td>
                <td><a href="stadium.php?id=<?= $stadium['id'] ?>"><?= h($stadium['name']) ?></a></td>
                <td><?= h($stadium['city']) ?></td>
                <td><?= h($stadium['rounds']) ?></td>
              </tr>
            <?php } ?>
          </tbody>
        </table>
      </div>
      <p>These are the bid proposals. See the <a href="index.php#stadiums">stadium directory</a> for venue updates.</p>
    </section>

    <section>
      <h2>Proposed Host Cities</h2>
      <ul>
        <li>Riyadh - 8 stadiums</li>
        <li>Jeddah - 4 stadiums</li>
        <li>Al Khobar - 1 stadium</li>
        <li>Abha - 1 stadium</li>
        <li>NEOM - 1 stadium</li>
      </ul>
      <p>Learn more about the tournament on the <a href="https://www.fifa.com/" target="_blank">FIFA website</a>.</p>
    </section>
<?php require __DIR__ . '/../src/footer.php'; ?>
