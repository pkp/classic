{**
 * templates/frontend/pages/catalogCategory.tpl
 *
 * Copyright (c) 2014-2020 Simon Fraser University
 * Copyright (c) 2003-2020 John Willinsky
 * Distributed under the GNU GPL v3. For full terms see the file docs/COPYING.
 *
 * @brief Display the page to view a category of the catalog.
 *
 * @uses $category Category Current category being viewed
 * @uses $results array List of published submissions in this category
 * @uses $parentCategory Category Parent category if one exists
 * @uses $subcategories array List of subcategories if they exist
 * @uses $orderBy string Order option
 * @uses $orderDir string When set, either 'asc' or 'desc'
 *}
{include file="frontend/components/header.tpl" pageTitleTranslated=$category->getLocalizedTitle()|escape}

<main class="page page_catalog_category">
	<div class="container-fluid container-page container-narrow">
		<h1>
			{$category->getLocalizedTitle()|escape}
		</h1>

		{* Count of articles in this category *}
		<div class="article_count">
			{translate key="catalog.browseTitles" numTitles=$results->total()}
		</div>

		{* Image and description *}
		{assign var="image" value=$category->getImage()}
		{assign var="description" value=$category->getLocalizedDescription()|strip_unsafe_html}
		<div class="about_section{if $image} has_image{/if}{if $description} has_description{/if}">
			{if $image}
				<div class="cover" href="{url router=PKP\core\PKPApplication::ROUTE_PAGE page="catalog" op="fullSize" type="category" id=$category->getId()}">
					<img src="{url router=PKP\core\PKPApplication::ROUTE_PAGE page="catalog" op="thumbnail" type="category" id=$category->getId()}" alt="null" />
				</div>
			{/if}
			<div class="catalog-category-description">
				{$description|strip_unsafe_html}
			</div>
		</div>

		{if $subcategories|@count}
		<nav class="subcategories" role="navigation">
			<h2>
				{translate key="catalog.category.subcategories"}
			</h2>
			<ul>
				{foreach from=$subcategories item=subcategory}
					<li>
						<a href="{url op="category" path=$subcategory->getPath()}">
							{$subcategory->getLocalizedTitle()|escape}
						</a>
					</li>
				{/foreach}
			</ul>
		</nav>
		{/if}

		<h2 class="title">
			{translate key="catalog.category.heading"}
		</h2>

		{* No published titles in this category *}
		{if !$results->total()}
			<p>{translate key="catalog.category.noItems"}</p>
		{else}
			<ul class="cmp_article_list articles">
				{foreach from=$results item=result}
					<li>
						{include file="frontend/objects/article_summary.tpl" article=$result.submission hideGalleys=true}
					</li>
				{/foreach}
			</ul>

			{* Pagination *}
			<div class="cmp_pagination">
				<div class="search-pagination-results">
					<span>{page_info iterator=$results}</span>
				</div>
				<div class="search-pagination-numbers">
					{page_links anchor="results" iterator=$results name="category" query=$query searchContext=$searchContext authors=$authors dateFromMonth=$dateFromMonth dateFromDay=$dateFromDay dateFromYear=$dateFromYear dateToMonth=$dateToMonth dateToDay=$dateToDay dateToYear=$dateToYear orderBy=$orderBy orderDir=$orderDir}
				</div>
			</div>
		{/if}
	</div>
</main><!-- .page -->

{include file="frontend/components/footer.tpl"}
