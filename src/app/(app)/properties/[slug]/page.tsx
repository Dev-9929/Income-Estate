import { redirect, notFound } from 'next/navigation'
import { getPropertyDetailBySlug } from '@/data/property-detail-data'
import propertiesRaw from '@/data/properties.json'
import type { Property } from '@/types/property'

export interface PropertySlugRedirectProps {
  params: Promise<{ slug: string }>
}

const BRANDED_SLUGS = new Set([
  'skyline-arcadia',
  'greenz-by-danube',
  'greenz-danube',
  'tonino-lamborghini-residences',
])

export default async function PropertySlugRedirectPage({ params }: PropertySlugRedirectProps) {
  const { slug } = await params

  if (!slug) {
    redirect('/roi-properties')
  }

  // 1. Check detail data dataset (includes properties.json fallback)
  const detail = getPropertyDetailBySlug(slug)
  if (detail) {
    const isBranded =
      BRANDED_SLUGS.has(detail.slug) ||
      detail.heroLabel?.toLowerCase().includes('branded') ||
      detail.propertyType?.toLowerCase().includes('residential')
    const category = isBranded ? 'branded-residences' : 'roi-properties'
    redirect(`/${category}/${detail.slug}`)
  }

  // 2. Check raw properties dataset
  const rawProp = (propertiesRaw as Property[]).find((p) => p.slug === slug || p.id === slug)
  if (rawProp) {
    const isBranded = BRANDED_SLUGS.has(rawProp.slug) || rawProp.category === 'apartment'
    const category = isBranded ? 'branded-residences' : 'roi-properties'
    redirect(`/${category}/${rawProp.slug}`)
  }

  // If slug doesn't exist anywhere
  notFound()
}
