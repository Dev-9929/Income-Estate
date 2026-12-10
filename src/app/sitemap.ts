import type { MetadataRoute } from 'next'
import {
  getAllLiveBlogPosts,
  getAllLiveNewsPosts,
  getAllWordPressProperties,
} from '@/lib/wordpress'

const PROPERTY_CATEGORIES = ['roi-properties', 'branded-residences', 'other-properties'] as const

function toValidDate(raw?: string): Date {
  if (!raw) return new Date()
  const parsed = new Date(raw)
  return Number.isNaN(parsed.getTime()) ? new Date() : parsed
}

export default async function sitemap(): Promise<MetadataRoute.Sitemap> {
  const baseUrl = process.env.NEXT_PUBLIC_SERVER_URL || 'https://income-estate.com'
  const [roiProps, brandedProps, otherProps, blogPosts, newsPosts] = await Promise.all([
    getAllWordPressProperties('roi-properties'),
    getAllWordPressProperties('branded-residences'),
    getAllWordPressProperties('other-properties'),
    getAllLiveBlogPosts(),
    getAllLiveNewsPosts(),
  ])

  const staticRoutes: MetadataRoute.Sitemap = [
    {
      url: baseUrl,
      lastModified: new Date(),
      changeFrequency: 'daily',
      priority: 1.0,
    },
    {
      url: `${baseUrl}/about`,
      lastModified: new Date(),
      changeFrequency: 'monthly',
      priority: 0.7,
    },
    {
      url: `${baseUrl}/contact`,
      lastModified: new Date(),
      changeFrequency: 'monthly',
      priority: 0.7,
    },
    {
      url: `${baseUrl}/blogs`,
      lastModified: new Date(),
      changeFrequency: 'daily',
      priority: 0.8,
    },
    {
      url: `${baseUrl}/news`,
      lastModified: new Date(),
      changeFrequency: 'daily',
      priority: 0.8,
    },
    {
      url: `${baseUrl}/how-it-works`,
      lastModified: new Date(),
      changeFrequency: 'monthly',
      priority: 0.7,
    },
    {
      url: `${baseUrl}/services`,
      lastModified: new Date(),
      changeFrequency: 'monthly',
      priority: 0.7,
    },
  ]

  const categoryRoutes: MetadataRoute.Sitemap = PROPERTY_CATEGORIES.map((category) => ({
    url: `${baseUrl}/${category}`,
    lastModified: new Date(),
    changeFrequency: 'daily',
    priority: 0.9,
  }))

  const categoryBuckets: Array<{ category: string; items: typeof roiProps }> = [
    { category: 'roi-properties', items: roiProps },
    { category: 'branded-residences', items: brandedProps },
    { category: 'other-properties', items: otherProps },
  ]

  const seenPropertyUrls = new Set<string>()
  const detailRoutes: MetadataRoute.Sitemap = []

  for (const bucket of categoryBuckets) {
    for (const prop of bucket.items) {
      if (!prop.slug) continue
      const url = `${baseUrl}/${bucket.category}/${prop.slug}`
      if (seenPropertyUrls.has(url)) continue
      seenPropertyUrls.add(url)
      detailRoutes.push({
        url,
        lastModified: new Date(),
        changeFrequency: 'weekly',
        priority: 0.8,
      })
    }
  }

  const blogRoutes: MetadataRoute.Sitemap = blogPosts.map((post) => ({
    url: `${baseUrl}/blogs/${post.slug}`,
    lastModified: toValidDate(post.date),
    changeFrequency: 'weekly',
    priority: 0.8,
  }))

  const newsRoutes: MetadataRoute.Sitemap = newsPosts.map((post) => ({
    url: `${baseUrl}/news/${post.slug}`,
    lastModified: toValidDate(post.date),
    changeFrequency: 'weekly',
    priority: 0.8,
  }))

  return [...staticRoutes, ...categoryRoutes, ...detailRoutes, ...blogRoutes, ...newsRoutes]
}
