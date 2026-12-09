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
    <span className={`inline-flex items-center gap-2 w-fit whitespace-nowrap text-xs text-[#535353] bg-[#eff4ff] border border-[#c7c4ff] rounded-lg px-2.5 py-1 ${className}`}>
      <span className="material-symbols-outlined text-[16px] text-[#082f49]">calendar_month</span>
      {text}
    </span>
  )
}
