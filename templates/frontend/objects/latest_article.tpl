{**
 * templates/frontend/objects/latest_article.tpl
 *
 * Copyright (c) 2014-2026 Simon Fraser University
 * Copyright (c) 2003-2026 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @brief The journal's most recently published articles, for the homepage
 *
 * @uses $articles LengthAwarePaginator Published articles, newest first
 * @uses $heading string HTML heading element, default: h2
 *}
<section class="latest_articles">
	<{$heading|default:"h2"}>
		{translate key="submissions.published.latest"}
	</{$heading|default:"h2"}>
	<div class="section_content">
		{foreach from=$articles item=article}
			{include file="frontend/objects/article_summary.tpl" headingLevel="3"}
		{/foreach}
	</div>
	<div class="cmp_pagination">
		<div class="search-pagination-results">
			<span>{page_info iterator=$articles}</span>
		</div>
		<div class="search-pagination-numbers">
			{page_links iterator=$articles name="publishedPublications"}
		</div>
	</div>
</section>
