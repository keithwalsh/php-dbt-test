<?php

namespace App\DataPlatform\Transform\SqlModels\Services;

use App\DataPlatform\Transform\SqlModels\Exceptions\CircularDependencyException;
use App\DataPlatform\Transform\SqlModels\Exceptions\ModelNotFoundException;

class DependencyResolver
{
    /**
     * @param  array<string,string>  $compiledSqlByModel
     * @return array<int,string>
     */
    public function executionOrder(array $compiledSqlByModel): array
    {
        $graph = [];

        foreach ($compiledSqlByModel as $model => $sql) {
            preg_match_all("/ref\\('([^']+)'\\)/", $sql, $matches);
            $graph[$model] = $matches[1] ?? [];
        }

        foreach ($graph as $model => $dependencies) {
            foreach ($dependencies as $dependency) {
                if (! array_key_exists($dependency, $compiledSqlByModel)) {
                    throw new ModelNotFoundException("Model [{$model}] depends on unknown model [{$dependency}]");
                }
            }
        }

        return $this->topologicalSort($graph);
    }

    /**
     * @param array<string,array<int,string>> $graph
     * @return array<int,string>
     */
    private function topologicalSort(array $graph): array
    {
        $visited = [];
        $temp = [];
        $order = [];

        $visit = function (string $node) use (&$visit, &$visited, &$temp, &$order, $graph): void {
            if (isset($temp[$node])) {
                throw new CircularDependencyException("Circular dependency detected at [{$node}]");
            }

            if (isset($visited[$node])) {
                return;
            }

            $temp[$node] = true;
            foreach ($graph[$node] ?? [] as $dependency) {
                $visit($dependency);
            }
            unset($temp[$node]);

            $visited[$node] = true;
            $order[] = $node;
        };

        foreach (array_keys($graph) as $node) {
            $visit($node);
        }

        return array_values(array_unique($order));
    }
}
