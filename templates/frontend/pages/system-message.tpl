{**
 * templates/frontend/pages/system-message.tpl
 *
 * Copyright (c) 2014-2020 Simon Fraser University
 * Copyright (c) 2003-2020 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * Generic message page.
 * Displays a simple message and (optionally) a return link.
 *}
{assign var="pageTitleTranslated" value=$title}
{include file="frontend/components/header.tpl"}

<div class="page page_{if $type}{$type}{else}message{/if}">
	<div class="container-fluid container-page container-narrow">
		{include file="frontend/components/headings.tpl" currentTitle=$title}
		<div class="message-description">
			{$message|strip_unsafe_html}
		</div>
		{if $backLink}
			<div class="cmp_back_link">
				<a href="{$backLink}">{$backLinkLabel}</a>
			</div>
		{/if}
	</div>
</div>

{include file="frontend/components/footer.tpl"}
