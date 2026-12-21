<x-admin::cms.text-field :name="$base.'.question'" label="Pertanyaan" :value="$item['question'] ?? null" :max="250" :rows="2" required />
<x-admin::cms.text-field :name="$base.'.answer'" label="Jawaban" :value="$item['answer'] ?? null" :max="2000" :rows="6" required />
