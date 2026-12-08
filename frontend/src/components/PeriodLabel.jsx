function formatDate(value) {
  if (!value) return ''
  const [year, month, day] = String(value).slice(0, 10).split('-')
  if (!year || !month || !day) return ''
  return `${day}/${month}/${year}`
}

export default function PeriodLabel({ startDate, endDate, className = '' }) {
  const start = formatDate(startDate)
  const end = formatDate(endDate)
  if (!start && !end) return null

  let text
  if (start && end) text = `Período: ${start} até ${end}`
  else if (start) text = `Período: a partir de ${start}`
  else text = `Período: até ${end}`

  return (
    <span className={`inline-flex items-center gap-1 whitespace-nowrap text-xs text-on-surface-variant ${className}`}>
      <span className="material-symbols-outlined text-[14px]">calendar_month</span>
      {text}
    </span>
  )
}
