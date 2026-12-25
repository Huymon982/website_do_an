<style>
:root {
    --cham-sky:#e6efff;
    --cham-ink:#091377;
    --cham-blue:#058df4;
    --cham-violet:#8554fa;
    --cham-page:linear-gradient(115deg,#e2eeff,#edf1ff 54%,#ebe5ff);
    --cham-banner-fade:linear-gradient(transparent,black 12%,black 90%,transparent);
    --cham-avatar:linear-gradient(135deg,#a07aff,#7042ee);
    --cham-panel:linear-gradient(145deg,#f1f7ff,#daeaff);
    --cham-lilac:linear-gradient(145deg,#f5f1ff,#e8dfff);
}
body:has(#home .student-banner), body:has(#dashboard) {
    background:var(--cham-page)!important;
}
body .side #nav button.active, body .topbar .admin-top-nav button.active {
    background:#d4e4ff!important;
    color:#123caa!important;
}
body .account-trigger, body .admin-account-trigger {
    background:#deebffdb!important;
    border-color:#d1e2ff!important;
    color:#163888!important;
}
body .account-trigger .avatar, body .admin-account-trigger .admin-avatar {
    background:var(--cham-avatar)!important;
    color:white!important;
}
#dashboard .stat .stat-ico {background:#dcecff;color:var(--cham-blue)}
#dashboard .stat:nth-child(even) .stat-ico {background:#ebe4ff;color:var(--cham-violet)}
#home .choice-copy p, #home .choice-hint, #dashboard .quick small,
#dashboard .bar-line, #dashboard .stat small {color:#354982}
body .side #nav, body .topbar .admin-top-nav {
    background:#ffffff85!important;
    border-color:#dae6ff!important;
    box-shadow:0 5px 16px #174d9b10;
}
#home .home-choice, #home .home-shortcuts, #dashboard .card {
    background:var(--cham-panel)!important;
    border-color:#9dcaff!important;
    box-shadow:0 5px 12px #4558c21a;
}
#home .home-choice.text, #dashboard .grid2>.card:last-child {
    background:var(--cham-lilac)!important;
    border-color:#c3afff!important;
}
#home .home-shortcuts, #dashboard .stat.card {
    background:#ffffff85!important;
    border-color:#ccd9fa!important;
}
#home .student-banner, #home .home-choice h3, #home .voice .choice-label,
#dashboard .admin-banner h1, #dashboard .admin-banner p,
#dashboard .card-title, #dashboard .stat strong, #dashboard .quick b {
    color:var(--cham-ink);
}
#home .voice .choice-action {background:linear-gradient(110deg,#0098fa,#0ba6ff)}
#home .text .choice-action {background:linear-gradient(110deg,#8456fb,#9968ff)}
#home .choice-action:hover {filter:brightness(.92)}
#home .text .choice-label {color:#4220ad}
#home .voice .choice-label span, #home .home-shortcut:first-child .shortcut-icon,
#dashboard .quick i {color:var(--cham-blue)}
#home .text .choice-label span, #home .shortcut-icon {color:var(--cham-violet)}
#home .choice-art {
    display:grid;place-items:center;justify-self:center;
    width:min(92%,11vw);aspect-ratio:1;border-radius:50%;
    background:linear-gradient(145deg,#ffffff60,transparent);
    box-shadow:inset 0 0 0 .65vw #ffffff50;
}
#home .choice-art svg {width:80%;height:auto}
#dashboard .notice {background:#e8e4ff;color:#484a97}
#dashboard .bar-bg {background:#dedff4}
#dashboard .bar-bg i {background:linear-gradient(90deg,#624df4,#7950f8)}
#dashboard .quick {background:#ffffffbf;border-color:#d6e6fb}
#dashboard .quick:hover {background:#deedff;border-color:#93bdf2}
@media(min-width:851px){
    #home .student-banner {min-height:19vw}
    #home .student-banner h2:after {
        border:0; background:linear-gradient(90deg,#8450ff,#008fff);
        height:1.1vw;bottom:-1.6vw;
        clip-path:polygon(0 100%,10% 64%,25% 28%,40% 7%,50% 0,60% 7%,75% 28%,90% 64%,100% 100%,75% 64%,50% 42%,25% 64%);
    }
}
@media(max-width:850px){
    #home .choice-art {width:min(90%,105px)}
}
</style>