<?php

namespace App\Http\Controllers;

use App\Models\Feed;
use App\Models\FeedNorm;
use App\Models\Taxon;
use App\Models\WorkNorm;
use App\Models\WorkType;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class TaxonController extends Controller
{
    /** Дерево класифікатора (динамічна ієрархія). */
    public function index()
    {
        $roots = Taxon::whereNull('parent_id')->with('children.children.children.children')->orderBy('name')->get();
        $counts = collect(DB::select('SELECT id, fn_taxon_animal_count(id) AS cnt FROM taxon'))->pluck('cnt', 'id');
        return view('taxa.index', compact('roots', 'counts'));
    }

    public function show(Taxon $taxon)
    {
        $taxon->load('feedNorms.feed', 'workNorms.workType', 'children', 'parent');
        $effectiveFeed = DB::select('WITH RECURSIVE anc AS (
                SELECT id, parent_id, 0 AS depth FROM taxon WHERE id = ?
                UNION ALL SELECT t.id, t.parent_id, anc.depth + 1 FROM taxon t JOIN anc ON t.id = anc.parent_id)
            SELECT f.name, f.unit, n.daily_qty, x.name AS source FROM (
                SELECT fn.*, anc.depth, ROW_NUMBER() OVER (PARTITION BY fn.feed_id ORDER BY anc.depth) rn
                FROM anc JOIN feed_norm fn ON fn.taxon_id = anc.id) n
            JOIN feed f ON f.id = n.feed_id JOIN taxon x ON x.id = n.taxon_id
            WHERE n.rn = 1 ORDER BY f.name', [$taxon->id]);
        $effectiveWork = DB::select('WITH RECURSIVE anc AS (
                SELECT id, parent_id, 0 AS depth FROM taxon WHERE id = ?
                UNION ALL SELECT t.id, t.parent_id, anc.depth + 1 FROM taxon t JOIN anc ON t.id = anc.parent_id)
            SELECT w.name, n.period_days, x.name AS source FROM (
                SELECT wn.*, anc.depth, ROW_NUMBER() OVER (PARTITION BY wn.work_type_id ORDER BY anc.depth) rn
                FROM anc JOIN work_norm wn ON wn.taxon_id = anc.id) n
            JOIN work_type w ON w.id = n.work_type_id JOIN taxon x ON x.id = n.taxon_id
            WHERE n.rn = 1 ORDER BY w.name', [$taxon->id]);
        $feeds = Feed::orderBy('name')->get();
        $workTypes = WorkType::orderBy('name')->get();
        return view('taxa.show', compact('taxon', 'effectiveFeed', 'effectiveWork', 'feeds', 'workTypes'));
    }

    public function create(Request $request)
    {
        return view('taxa.form', ['taxon' => new Taxon(['parent_id' => $request->parent_id]), 'parents' => Taxon::orderBy('name')->get()]);
    }

    public function store(Request $request)
    {
        $data = $this->validated($request);
        return $this->attempt(fn () => Taxon::create($data), 'Таксон «' . $data['name'] . '» додано', '/taxa');
    }

    public function edit(Taxon $taxon)
    {
        return view('taxa.form', ['taxon' => $taxon, 'parents' => Taxon::where('id', '<>', $taxon->id)->orderBy('name')->get()]);
    }

    public function update(Request $request, Taxon $taxon)
    {
        $data = $this->validated($request, $taxon->id);
        return $this->attempt(fn () => $taxon->update($data), 'Таксон «' . $data['name'] . '» оновлено', '/taxa/' . $taxon->id);
    }

    public function destroy(Taxon $taxon)
    {
        return $this->attempt(fn () => $taxon->delete(), 'Таксон видалено', '/taxa');
    }

    public function storeFeedNorm(Request $request, Taxon $taxon)
    {
        $data = $request->validate(['feed_id' => 'required|exists:feed,id', 'daily_qty' => 'required|numeric|min:0.001|max:9999']);
        return $this->attempt(fn () => FeedNorm::updateOrInsert(['taxon_id' => $taxon->id, 'feed_id' => $data['feed_id']], ['daily_qty' => $data['daily_qty']]),
            'Норму годування збережено', '/taxa/' . $taxon->id);
    }

    public function destroyFeedNorm(Taxon $taxon, int $feed)
    {
        return $this->attempt(fn () => FeedNorm::where(['taxon_id' => $taxon->id, 'feed_id' => $feed])->delete(), 'Норму видалено', '/taxa/' . $taxon->id);
    }

    public function storeWorkNorm(Request $request, Taxon $taxon)
    {
        $data = $request->validate(['work_type_id' => 'required|exists:work_type,id', 'period_days' => 'required|integer|min:1|max:3650']);
        return $this->attempt(fn () => WorkNorm::updateOrInsert(['taxon_id' => $taxon->id, 'work_type_id' => $data['work_type_id']], ['period_days' => $data['period_days']]),
            'Регламент роботи збережено', '/taxa/' . $taxon->id);
    }

    public function destroyWorkNorm(Taxon $taxon, int $workType)
    {
        return $this->attempt(fn () => WorkNorm::where(['taxon_id' => $taxon->id, 'work_type_id' => $workType])->delete(), 'Регламент видалено', '/taxa/' . $taxon->id);
    }

    private function validated(Request $request, ?int $id = null): array
    {
        return $request->validate([
            'parent_id' => 'nullable|exists:taxon,id',
            'name' => 'required|max:100|unique:taxon,name' . ($id ? ",$id" : ''),
            'latin_name' => 'nullable|max:100',
            'taxon_rank' => 'required|in:' . implode(',', Taxon::RANKS),
            'description' => 'nullable|max:255',
        ]);
    }
}
