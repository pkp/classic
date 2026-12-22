{**
 * templates/frontend/components/navigationMenu.tpl
 *
 * Copyright (c) 2014-2020 Simon Fraser University
 * Copyright (c) 2003-2020 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @brief Template for primary and user menus
 *
 *}

{if $navigationMenu}
	<ul id="{$id|escape}" class="{$ulClass|escape} nav nav-tabs">
		{foreach key=field item=navigationMenuItemAssignment from=$navigationMenu->menuTree}
			{if !$navigationMenuItemAssignment->navigationMenuItem->getIsDisplayed()}
				{continue}
			{/if}
			{assign var=navigationMenuItemUrl value=$navigationMenuItemAssignment->navigationMenuItem->getUrl()}
			{assign var=navigationMenuItemPath value=$navigationMenuItemUrl|regex_replace:"/[\?#].*$/":""}
			{if !empty($navigationMenuItemAssignment->children)}
				{assign var=navItemType value=$navigationMenuItemAssignment->navigationMenuItem->getType()|escape}
				<li class="{$liClass|escape} nav-item dropdown">
					<a{if $navItemType === "NMI_TYPE_USER_DASHBOARD"} id="user-dashboard-link"{/if}
							class="nav-link dropdown-toggle{if !($languageToggleLocales && $languageToggleLocales|@count > 1)} locales-toggle-off{/if}"
							href="{$navigationMenuItemUrl|escape}"{if $navigationMenuItemPath == $navigationMenuCurrentUrl} aria-current="page"{/if} role="button"
							data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
						{$navigationMenuItemAssignment->navigationMenuItem->getLocalizedTitle()|escape}
					</a>
					<div class="navigation-dropdown dropdown-menu dropdown-menu-right" aria-labelledby="navbarDropdown">
						{foreach key=childField item=childNavigationMenuItemAssignment from=$navigationMenuItemAssignment->children}
							{if $childNavigationMenuItemAssignment->navigationMenuItem->getIsDisplayed()}
								{assign var=childNavigationMenuItemUrl value=$childNavigationMenuItemAssignment->navigationMenuItem->getUrl()}
								{assign var=childNavigationMenuItemPath value=$childNavigationMenuItemUrl|regex_replace:"/[\?#].*$/":""}
								<a class="{$liClass|escape} dropdown-item"
								   href="{$childNavigationMenuItemUrl|escape}"{if $childNavigationMenuItemPath == $navigationMenuCurrentUrl} aria-current="page"{/if}>
									{$childNavigationMenuItemAssignment->navigationMenuItem->getLocalizedTitle()|escape}
								</a>
							{/if}
						{/foreach}
					</div>
				</li>
			{else}
				<li class="{$liClass|escape} nav-item">
					<a class="nav-link"
					   href="{$navigationMenuItemUrl|escape}"{if $navigationMenuItemPath == $navigationMenuCurrentUrl} aria-current="page"{/if}>{$navigationMenuItemAssignment->navigationMenuItem->getLocalizedTitle()|escape}</a>
				</li>
			{/if}
		{/foreach}
	</ul>
{/if}
