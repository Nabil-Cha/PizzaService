
<nav>
    <ul>
        <li>
            <a href="<?= htmlspecialchars(Router::generateUrl("order")) ?>">
                Bestellung
            </a>
        </li>

        <li>
            <a href="<?= htmlspecialchars(Router::generateUrl("baker")) ?>">
                Bäcker
            </a>
        </li>

        <li>
            <a href="<?= htmlspecialchars(Router::generateUrl("driver")) ?>">
                Fahrer
            </a>
        </li>

        <li>
            <a href="<?= htmlspecialchars(Router::generateUrl("customer")) ?>">
                Kunde
            </a>
        </li>
    </ul>
</nav>
