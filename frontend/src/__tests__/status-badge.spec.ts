import { describe, it, expect } from 'vitest'
import { mount } from '@vue/test-utils'
import StatusBadge from '@/components/StatusBadge.vue'

describe('StatusBadge', () => {
  it('renders the status text with underscores replaced', () => {
    const wrapper = mount(StatusBadge, { props: { value: 'in_progress' } })
    expect(wrapper.text()).toBe('in progress')
  })

  it('renders an unknown value without throwing', () => {
    const wrapper = mount(StatusBadge, { props: { value: 'mystery' } })
    expect(wrapper.text()).toBe('mystery')
  })
})
