import React from 'react'
import type { Metadata } from 'next'
import { getAllLiveBlogPosts, getWordPressPageBySlug } from '@/lib/wordpress'
import { generateWPSEOMetadata, YoastJsonLd } from '@/lib/seo'
import { BlogListingClient } from './BlogListingClient'

export const revalidate = 60 // Next.js ISR: Revalidate every 60 seconds

export async function generateMetadata(): Promise<Metadata> {
  const baseUrl = process.env.NEXT_PUBLIC_SERVER_URL || 'https://income-estate.com'
  const wpPage = await getWordPressPageBySlug('blogs')

  return generateWPSEOMetadata({
    seoData: wpPage?.seo,
    fallbackTitle: 'Blogs & Insights | Income Estate',
    fallbackDesc:
      'Explore expert analysis, research guides, and market trends on fractional real estate investments and high-ROI hospitality assets.',
    fallbackCanonical: `${baseUrl}/blogs`,
  })
}

export default async function BlogListingPage() {
  const [posts, wpPage] = await Promise.all([
    getAllLiveBlogPosts(),
    getWordPressPageBySlug('blogs'),
  ])

  return (
    <>
      <YoastJsonLd schemaRaw={wpPage?.seo?.schema?.raw} />
      <BlogListingClient initialPosts={posts} />
    </>
  )
}
