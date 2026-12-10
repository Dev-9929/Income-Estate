import { NextRequest, NextResponse } from 'next/server'
import { revalidatePath } from 'next/cache'

const PROPERTY_CATEGORIES = ['roi-properties', 'branded-residences', 'other-properties'] as const

export async function POST(request: NextRequest) {
  try {
    const { searchParams } = new URL(request.url)
    let body: Record<string, unknown> = {}

    try {
      body = await request.json()
    } catch {
      // Body may be empty if params are sent via query string
    }

    const secret =
      (typeof body.secret === 'string' ? body.secret : null) ||
      searchParams.get('secret') ||
      request.headers.get('x-revalidate-secret')

    const expectedSecret =
      process.env.WORDPRESS_REVALIDATE_SECRET || process.env.REVALIDATION_SECRET

    if (!expectedSecret) {
      return NextResponse.json(
        { message: 'Revalidation secret is not configured on the server' },
        { status: 500 }
      )
    }

    if (!secret || secret !== expectedSecret) {
      return NextResponse.json(
        { message: 'Invalid revalidation secret token' },
        { status: 401 }
      )
    }

    const path = (typeof body.path === 'string' ? body.path : null) || searchParams.get('path')
    const category =
      (typeof body.category === 'string' ? body.category : null) || searchParams.get('category')
    const slug = (typeof body.slug === 'string' ? body.slug : null) || searchParams.get('slug')
    const contentType =
      (typeof body.type === 'string' ? body.type : null) || searchParams.get('type')

    const pathsToRevalidate = new Set<string>(['/', '/roi-properties', '/branded-residences'])

    if (path) {
      pathsToRevalidate.add(path.startsWith('/') ? path : `/${path}`)
    }

    if (contentType === 'post' || contentType === 'blog') {
      pathsToRevalidate.add('/blogs')
      if (slug) pathsToRevalidate.add(`/blogs/${slug}`)
    } else if (contentType === 'news') {
      pathsToRevalidate.add('/news')
      if (slug) pathsToRevalidate.add(`/news/${slug}`)
    } else if (contentType === 'page') {
      if (slug) pathsToRevalidate.add(`/${slug}`)
    } else {
      if (category) {
        pathsToRevalidate.add(`/${category}`)
      }
      if (slug) {
        if (category) {
          pathsToRevalidate.add(`/${category}/${slug}`)
        } else {
          for (const cat of PROPERTY_CATEGORIES) {
            pathsToRevalidate.add(`/${cat}/${slug}`)
          }
        }
      }
    }

    const revalidatedPaths = Array.from(pathsToRevalidate)
    for (const targetPath of revalidatedPaths) {
      revalidatePath(targetPath)
    }

    return NextResponse.json({
      revalidated: true,
      paths: revalidatedPaths,
      now: Date.now(),
    })
  } catch (error) {
    console.error('Error handling revalidation webhook:', error)
    return NextResponse.json(
      { message: 'Error revalidating path', error: (error as Error).message },
      { status: 500 }
    )
  }
}
