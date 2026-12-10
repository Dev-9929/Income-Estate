'use client'

import React, { useState, useMemo, useRef, useEffect } from 'react'
import Link from 'next/link'
import Image from 'next/image'
import { ChevronDown, SlidersHorizontal, Check } from 'lucide-react'
import { Header } from '@/components/layout/Header'
import { Footer } from '@/components/layout/Footer'
import { PreFooterCta } from '@/components/home/PreFooterCta'
import { CalculatorModal } from '@/components/modals/CalculatorModal'
import { WPBlogPostNode, formatPostDate, calculateReadTime, cleanExcerpt } from '@/lib/wordpress'

interface BlogListingClientProps {
  initialPosts: WPBlogPostNode[]
}

interface CategoryOption {
  label: string
  count: number
}

export function BlogListingClient({ initialPosts }: BlogListingClientProps) {
  const [isCalcOpen, setIsCalcOpen] = useState(false)
  const [activeCategory, setActiveCategory] = useState('ALL')
  const [isDropdownOpen, setIsDropdownOpen] = useState(false)
  const [email, setEmail] = useState('')
  const [subscribed, setSubscribed] = useState(false)
  const dropdownRef = useRef<HTMLDivElement>(null)

  // Dynamically extract unique categories and post counts from live posts
  const categoryOptions = useMemo<CategoryOption[]>(() => {
    const counts = new Map<string, number>()

    initialPosts.forEach((post) => {
      const uniquePostCats = new Set<string>()
      post.categories?.nodes?.forEach((cat) => {
        if (cat.name) uniquePostCats.add(cat.name.toUpperCase())
      })
      uniquePostCats.forEach((catName) => {
        counts.set(catName, (counts.get(catName) || 0) + 1)
      })
    })

    const dynamicCats: CategoryOption[] = Array.from(counts.entries()).map(([label, count]) => ({
      label,
      count,
    }))

    return [{ label: 'ALL', count: initialPosts.length }, ...dynamicCats]
  }, [initialPosts])

  const filteredBlogs = useMemo(() => {
    if (activeCategory === 'ALL') return initialPosts
    return initialPosts.filter((blog) => {
      return blog.categories?.nodes?.some(
        (cat) => cat.name?.toUpperCase() === activeCategory
      )
    })
  }, [activeCategory, initialPosts])

  useEffect(() => {
    if (!isDropdownOpen) return

    const handleClickOutside = (event: MouseEvent) => {
      if (dropdownRef.current && !dropdownRef.current.contains(event.target as Node)) {
        setIsDropdownOpen(false)
      }
    }

    const handleKeyDown = (event: KeyboardEvent) => {
      if (event.key === 'Escape') {
        setIsDropdownOpen(false)
      }
    }

    document.addEventListener('mousedown', handleClickOutside)
    window.addEventListener('keydown', handleKeyDown)
    return () => {
      document.removeEventListener('mousedown', handleClickOutside)
      window.removeEventListener('keydown', handleKeyDown)
    }
  }, [isDropdownOpen])

  const handleSubscribe = (e: React.FormEvent) => {
    e.preventDefault()
    if (email) {
      setSubscribed(true)
      setTimeout(() => {
        setSubscribed(false)
        setEmail('')
      }, 3500)
    }
  }

  return (
    <div className="main-wrapper">
      {/* Header / Navigation */}
      <Header />

      {/* Hero Banner */}
      <section className="blogs-hero">
        <h1 className="blogs-hero-title">INSIGHTS &amp; BLOGS</h1>
      </section>

      {/* Blogs Layout */}
      <main className="container section-padding">
        {/* Top Toolbar: Breadcrumbs (Left) + Category Dropdown Filter (Right) */}
        <div className="blog-toolbar">
          <nav className="breadcrumbs" aria-label="breadcrumb">
            <Link href="/">Home</Link>
            <span>&gt;</span>
            <span>Blogs &amp; Insights</span>
          </nav>

          <div className="blog-dropdown-wrap" ref={dropdownRef}>
            <button
              type="button"
              className="blog-dropdown-trigger"
              aria-haspopup="listbox"
              aria-expanded={isDropdownOpen}
              aria-label="Filter blogs by category"
              onClick={() => setIsDropdownOpen((prev) => !prev)}
            >
              <span className="blog-dropdown-trigger-label">
                <SlidersHorizontal className="w-3.5 h-3.5 text-[#D4AF6A] flex-shrink-0" />
                <span className="blog-dropdown-trigger-value">
                  {activeCategory === 'ALL' ? 'Filter: All Categories' : activeCategory}
                </span>
              </span>
              <ChevronDown
                className={`w-4 h-4 text-[#061D15] flex-shrink-0 transition-transform duration-200 ${
                  isDropdownOpen ? 'rotate-180' : ''
                }`}
              />
            </button>

            {isDropdownOpen && (
              <div className="blog-dropdown-menu" role="listbox" aria-label="Blog categories">
                {categoryOptions.map((option) => {
                  const isActive = activeCategory === option.label
                  return (
                    <button
                      key={option.label}
                      type="button"
                      role="option"
                      aria-selected={isActive}
                      className={`blog-dropdown-option ${isActive ? 'active' : ''}`}
                      onClick={() => {
                        setActiveCategory(option.label)
                        setIsDropdownOpen(false)
                      }}
                    >
                      <span className="flex items-center gap-2 min-w-0 truncate">
                        {isActive && <Check className="w-3.5 h-3.5 text-[#D4AF6A] flex-shrink-0" />}
                        <span className="truncate">
                          {option.label === 'ALL' ? 'All Categories' : option.label}
                        </span>
                      </span>
                      <span className="blog-dropdown-count">({option.count})</span>
                    </button>
                  )
                })}
              </div>
            )}
          </div>
        </div>

        {/* Blogs Grid */}
        <div className="blogs-grid-main">
          {filteredBlogs.map((blog) => {
            const imageUrl =
              blog.featuredImage?.node?.sourceUrl || '/assets/wordpress_media/Sale-Leaseback-Model.jpg'
            const postCategory =
              blog.categories?.nodes?.[0]?.name?.toUpperCase() || 'FRACTIONAL GUIDE'
            const formattedDate = formatPostDate(blog.date)
            const readTime = calculateReadTime(blog.excerpt)
            const excerptText = cleanExcerpt(blog.excerpt)

            return (
              <article key={blog.slug} className="blog-card">
                <div className="blog-card-img-wrap" style={{ height: '220px', position: 'relative' }}>
                  <Image
                    src={imageUrl}
                    alt={blog.featuredImage?.node?.altText || blog.title}
                    fill
                    sizes="(max-width: 768px) 100vw, (max-width: 1200px) 50vw, 33vw"
                    style={{ objectFit: 'cover' }}
                  />
                  <span
                    style={{
                      position: 'absolute',
                      top: '1rem',
                      left: '1rem',
                      backgroundColor: 'var(--accent)',
                      color: 'var(--primary)',
                      fontSize: '0.7rem',
                      fontWeight: 700,
                      padding: '0.3rem 0.8rem',
                      borderRadius: '2px',
                      textTransform: 'uppercase',
                      letterSpacing: '0.05em',
                      zIndex: 2,
                    }}
                  >
                    {postCategory}
                  </span>
                </div>
                <div className="blog-card-body">
                  <div className="blog-card-meta">
                    <span>{formattedDate}</span>
                    <span>&bull;</span>
                    <span>{readTime}</span>
                  </div>
                  <h3 className="blog-card-title">
                    <Link href={`/blogs/${blog.slug}`} style={{ color: 'inherit', textDecoration: 'none' }}>
                      {blog.title}
                    </Link>
                  </h3>
                  <p className="blog-card-desc">{excerptText}</p>
                  <Link href={`/blogs/${blog.slug}`} className="blog-card-link">
                    READ MORE
                    <svg
                      viewBox="0 0 24 24"
                      width="14"
                      height="14"
                      fill="none"
                      stroke="currentColor"
                      strokeWidth="2.5"
                    >
                      <line x1="5" y1="12" x2="19" y2="12" />
                      <polyline points="12 5 19 12 12 19" />
                    </svg>
                  </Link>
                </div>
              </article>
            )
          })}
        </div>

        {/* Newsletter Subscription Section */}
        <section className="newsletter-section">
          <h3 className="newsletter-title">Subscribe to our Insights</h3>
          <p className="newsletter-desc">
            Stay updated with institutional fractional trends, market yield updates, and exclusive off-market
            resort asset launches delivered to your inbox.
          </p>
          <form className="newsletter-form" onSubmit={handleSubscribe}>
            <input
              type="email"
              placeholder="ENTER YOUR EMAIL"
              className="newsletter-input"
              value={email}
              onChange={(e) => setEmail(e.target.value)}
              required
            />
            <button type="submit" className="newsletter-btn">
              {subscribed ? 'SUBSCRIBED!' : 'SUBSCRIBE'}
            </button>
          </form>
        </section>
      </main>

      {/* Pre-Footer CTA */}
      <PreFooterCta onConnect={() => setIsCalcOpen(true)} />

      {/* Footer */}
      <Footer />

      {/* Calculator Modal */}
      <CalculatorModal isOpen={isCalcOpen} onClose={() => setIsCalcOpen(false)} />
    </div>
  )
}
