import React from 'react'
import type { Metadata } from 'next'
import { notFound, redirect } from 'next/navigation'
import { getWordPressPropertyBySlug, getAllWordPressProperties } from '@/lib/wordpress'
import { generateWPSEOMetadata, YoastJsonLd } from '@/lib/seo'
import { getAllPropertySlugs } from '@/data/property-detail-data'
import { PropertyDetailClient } from '@/components/properties/PropertyDetailClient'

export const revalidate = 60 // ISR revalidation every 60 seconds

const VALID_CATEGORIES = ['roi-properties', 'branded-residences', 'other-properties'] as const

export async function generateStaticParams() {
  const [roiProps, brandedProps, otherProps] = await Promise.all([
    getAllWordPressProperties('roi-properties'),
    getAllWordPressProperties('branded-residences'),
    getAllWordPressProperties('other-properties'),
  ])

  const params: Array<{ category: string; slug: string }> = []
  const seen = new Set<string>()

  const pushUnique = (category: string, slug?: string) => {
    if (!slug) return
    const key = `${category}:${slug}`
    if (seen.has(key)) return
    seen.add(key)
    params.push({ category, slug })
  }

  roiProps.forEach((p) => pushUnique('roi-properties', p.slug))
  brandedProps.forEach((p) => pushUnique('branded-residences', p.slug))
  otherProps.forEach((p) => pushUnique('other-properties', p.slug))

  for (const slug of getAllPropertySlugs()) {
    const isBranded =
      slug === 'skyline-arcadia' ||
      slug === 'greenz-by-danube' ||
      slug === 'tonino-lamborghini-residences'
    pushUnique(isBranded ? 'branded-residences' : 'roi-properties', slug)
  }

  return params
}

export async function generateMetadata({
  params,
}: {
  params: Promise<{ category: string; slug: string }>
}): Promise<Metadata> {
  const { category, slug } = await params

  if (!VALID_CATEGORIES.includes(category as (typeof VALID_CATEGORIES)[number])) {
    return {}
  }

  const res = await getWordPressPropertyBySlug(slug)
  if (!res) {
    return generateWPSEOMetadata({
      fallbackTitle: 'Property Not Found | Income Estate',
    })
  }

  const { detail, node } = res
  const title = `${detail.title} ${detail.titleAccent || ''} | Income Estate`
  const desc = `${detail.title} in ${detail.location} - ${detail.priceStarting} starting investment.`

  return generateWPSEOMetadata({
    seoData: node?.seo,
    fallbackTitle: title,
    fallbackDesc: desc,
    fallbackImage: detail.heroImage,
  })
}

export default async function PropertyDetailPage({
  params,
}: {
  params: Promise<{ category: string; slug: string }>
}) {
  const { category, slug } = await params

  if (!VALID_CATEGORIES.includes(category as (typeof VALID_CATEGORIES)[number])) {
    notFound()
  }

  const res = await getWordPressPropertyBySlug(slug)
  if (!res) {
    notFound()
  }

  const wpCategories = res.node?.propertyCategories?.nodes
    ?.map((c) => c.slug)
    .filter((s): s is (typeof VALID_CATEGORIES)[number] =>
      Boolean(s && VALID_CATEGORIES.includes(s as (typeof VALID_CATEGORIES)[number]))
    )
  if (
    wpCategories &&
    wpCategories.length > 0 &&
    !wpCategories.includes(category as (typeof VALID_CATEGORIES)[number])
  ) {
    redirect(`/${wpCategories[0]}/${slug}`)
  }

  // Fetch properties belonging ONLY to this category
  const categoryListing = await getAllWordPressProperties(category)

  // Filter out the current property so it doesn't show itself under "Similar Opportunities"
  const categorySimilar = categoryListing
    .filter((p) => p.slug !== slug)
    .map((p) => ({
      slug: p.slug,
      title: p.title,
      price: p.investment
        ? p.investment.toUpperCase().startsWith('STARTING')
          ? p.investment
          : `STARTING FROM ${p.investment}`
        : 'STARTING FROM ₹ 70 LACS.',
      image: p.image,
    }))

  const detailWithCategorySimilar = {
    ...res.detail,
    similarProperties: categorySimilar,
  }

  return (
    <>
      <YoastJsonLd schemaRaw={res.node?.seo?.schema?.raw} />
      <PropertyDetailClient property={detailWithCategorySimilar} categorySlug={category} />
    </>
  )
}
