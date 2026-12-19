<?php

declare(strict_types=1);

namespace Webconsulting\Desiderio\Data;

/**
 * The texts of the login page and the member page, per language. A site
 * language without texts of its own shows the English ones.
 */
final class LoginAreaTexts
{
    /**
     * @return array<string, array{
     *     loginTitle: string,
     *     loginNavigation: string,
     *     loginEyebrow: string,
     *     loginText: string,
     *     memberTitle: string,
     *     memberEyebrow: string,
     *     memberText: string,
     *     helpTitle: string,
     *     helpText: string
     * }>
     */
    public static function all(): array
    {
        return [
            'en' => [
                'loginTitle' => 'Member login',
                'loginNavigation' => 'Login and member area',
                'loginEyebrow' => 'Member area',
                'loginText' => 'Log in with your username and password. You then go straight to the member area.',
                'memberTitle' => 'Member area',
                'memberEyebrow' => 'You are logged in',
                'memberText' => 'Only members see this page. Visitors who open its address land on the login page first.',
                'helpTitle' => 'What can you put here?',
                'helpText' => '<p>Use this page for content that is not meant for everyone:</p><ul><li>price lists and contracts for customers</li><li>minutes and dates for a club or a committee</li><li>downloads for partners</li></ul><p>You can protect a whole page or a single element. Open it in TYPO3, choose the tab “Access” and pick the group “Members”.</p>',
            ],
            'de' => [
                'loginTitle' => 'Mitglieder-Login',
                'loginNavigation' => 'Login und Mitgliederbereich',
                'loginEyebrow' => 'Mitgliederbereich',
                'loginText' => 'Melden Sie sich mit Benutzernamen und Passwort an. Danach kommen Sie direkt in den Mitgliederbereich.',
                'memberTitle' => 'Mitgliederbereich',
                'memberEyebrow' => 'Sie sind angemeldet',
                'memberText' => 'Diese Seite sehen nur Mitglieder. Wer ihre Adresse ohne Anmeldung öffnet, landet zuerst auf der Login-Seite.',
                'helpTitle' => 'Was gehört hierher?',
                'helpText' => '<p>Nutzen Sie diese Seite für Inhalte, die nicht für alle bestimmt sind:</p><ul><li>Preislisten und Verträge für Kunden</li><li>Protokolle und Termine für Verein oder Gremium</li><li>Downloads für Partner</li></ul><p>Schützen können Sie eine ganze Seite oder ein einzelnes Element. Öffnen Sie es in TYPO3, wählen Sie den Reiter „Zugriff“ und dort die Gruppe „Members“.</p>',
            ],
            'zh' => [
                'loginTitle' => '会员登录',
                'loginNavigation' => '登录与会员区',
                'loginEyebrow' => '会员区',
                'loginText' => '请输入用户名和密码登录，登录后将直接进入会员区。',
                'memberTitle' => '会员区',
                'memberEyebrow' => '您已登录',
                'memberText' => '只有会员能看到此页面。未登录的访客打开此地址时，会先进入登录页面。',
                'helpTitle' => '这里可以放什么？',
                'helpText' => '<p>此页面适合放置不对所有人公开的内容：</p><ul><li>面向客户的价目表和合同</li><li>协会或委员会的会议记录与日程</li><li>供合作伙伴下载的文件</li></ul><p>您可以保护整个页面，也可以只保护单个元素。在 TYPO3 中打开它，切换到“访问”选项卡，选择“Members”用户组。</p>',
            ],
            'hu' => [
                'loginTitle' => 'Tagi bejelentkezés',
                'loginNavigation' => 'Bejelentkezés és tagi terület',
                'loginEyebrow' => 'Tagi terület',
                'loginText' => 'Jelentkezzen be felhasználónevével és jelszavával. Ezután rögtön a tagi területre jut.',
                'memberTitle' => 'Tagi terület',
                'memberEyebrow' => 'Ön bejelentkezett',
                'memberText' => 'Ezt az oldalt csak a tagok látják. Aki bejelentkezés nélkül nyitja meg a címét, először a bejelentkezési oldalra kerül.',
                'helpTitle' => 'Mi kerülhet ide?',
                'helpText' => '<p>Ez az oldal olyan tartalmaknak való, amelyek nem mindenkinek szólnak:</p><ul><li>árlisták és szerződések az ügyfeleknek</li><li>jegyzőkönyvek és időpontok egy egyesületnek vagy bizottságnak</li><li>letölthető fájlok a partnereknek</li></ul><p>Egész oldalt vagy egyetlen elemet is védhet. Nyissa meg a TYPO3-ban, válassza a „Hozzáférés” lapot, majd a „Members” csoportot.</p>',
            ],
        ];
    }
}
