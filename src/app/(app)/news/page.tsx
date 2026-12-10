import React from 'react'
import type { Metadata } from 'next'
import { getAllLiveNewsPosts, getWordPressPageBySlug } from '@/lib/wordpress'
import { generateWPSEOMetadata, YoastJsonLd } from '@/lib/seo'
import { NewsListingClient } from './NewsListingClient'

export const revalidate = 60 // Next.js ISR: Revalidate every 60 seconds

export async function generateMetadata(): Promise<Metadata> {
  const baseUrl = process.env.NEXT_PUBLIC_SERVER_URL || 'https://income-estate.com'
  const wpPage = await getWordPressPageBySlug('news')

  return generateWPSEOMetadata({
    seoData: wpPage?.seo,
    fallbackTitle: 'News | Income Estate',
    fallbackDesc:
      'Latest market news, RBI FEMA regulatory updates, luxury resort infrastructure developments, and fractional real estate insights.',
    fallbackCanonical: `${baseUrl}/news`,
  })
}

export default async function NewsListingPage() {
  const [posts, wpPage] = await Promise.all([
    getAllLiveNewsPosts(),
    getWordPressPageBySlug('news'),
  ])

  return (
    <>
      <YoastJsonLd schemaRaw={wpPage?.seo?.schema?.raw} />
      <NewsListingClient initialPosts={posts} />
    </>
  )
}
