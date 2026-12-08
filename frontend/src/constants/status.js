export const DEFAULT_STATUS = 'planejado'

export const STATUSES = [
  {
    value: 'planejado',
    label: 'Planejado',
    badge: 'bg-sky-50 text-sky-700 border-sky-200',
    dot: 'bg-sky-500',
  },
  {
    value: 'em_andamento',
    label: 'Em andamento',
    badge: 'bg-amber-50 text-amber-700 border-amber-200',
    dot: 'bg-amber-500',
  },
  {
    value: 'impedido',
    label: 'Impedido',
    badge: 'bg-orange-50 text-orange-700 border-orange-200',
    dot: 'bg-orange-500',
  },
  {
    value: 'cancelado',
    label: 'Cancelado',
    badge: 'bg-slate-100 text-slate-600 border-slate-200',
    dot: 'bg-slate-400',
  },
  {
    value: 'concluido',
    label: 'Concluído',
    badge: 'bg-green-50 text-green-700 border-green-200',
    dot: 'bg-green-500',
  },
]

const STATUS_MAP = Object.fromEntries(STATUSES.map((s) => [s.value, s]))

export const getStatus = (value) => STATUS_MAP[value] || STATUS_MAP[DEFAULT_STATUS]
