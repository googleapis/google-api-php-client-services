<?php
/*
 * Copyright 2014 Google Inc.
 *
 * Licensed under the Apache License, Version 2.0 (the "License"); you may not
 * use this file except in compliance with the License. You may obtain a copy of
 * the License at
 *
 * http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS, WITHOUT
 * WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied. See the
 * License for the specific language governing permissions and limitations under
 * the License.
 */

namespace Google\Service\Dataform;

class PropertyGraph extends \Google\Collection
{
  protected $collection_key = 'nodes';
  protected $dependencyTargetsType = Target::class;
  protected $dependencyTargetsDataType = 'array';
  /**
   * Human-readable description of the property graph.
   *
   * @var string
   */
  public $description;
  /**
   * Whether this action is disabled (i.e. should not be run).
   *
   * @var bool
   */
  public $disabled;
  protected $edgesType = GraphEdgeTable::class;
  protected $edgesDataType = 'array';
  /**
   * Rendered CREATE PROPERTY GRAPH DDL body.
   *
   * @var string
   */
  public $graphBody;
  protected $nodesType = GraphNodeTable::class;
  protected $nodesDataType = 'array';

  /**
   * A list of actions that this action depends on.
   *
   * @param Target[] $dependencyTargets
   */
  public function setDependencyTargets($dependencyTargets)
  {
    $this->dependencyTargets = $dependencyTargets;
  }
  /**
   * @return Target[]
   */
  public function getDependencyTargets()
  {
    return $this->dependencyTargets;
  }
  /**
   * Human-readable description of the property graph.
   *
   * @param string $description
   */
  public function setDescription($description)
  {
    $this->description = $description;
  }
  /**
   * @return string
   */
  public function getDescription()
  {
    return $this->description;
  }
  /**
   * Whether this action is disabled (i.e. should not be run).
   *
   * @param bool $disabled
   */
  public function setDisabled($disabled)
  {
    $this->disabled = $disabled;
  }
  /**
   * @return bool
   */
  public function getDisabled()
  {
    return $this->disabled;
  }
  /**
   * Edge tables in the property graph.
   *
   * @param GraphEdgeTable[] $edges
   */
  public function setEdges($edges)
  {
    $this->edges = $edges;
  }
  /**
   * @return GraphEdgeTable[]
   */
  public function getEdges()
  {
    return $this->edges;
  }
  /**
   * Rendered CREATE PROPERTY GRAPH DDL body.
   *
   * @param string $graphBody
   */
  public function setGraphBody($graphBody)
  {
    $this->graphBody = $graphBody;
  }
  /**
   * @return string
   */
  public function getGraphBody()
  {
    return $this->graphBody;
  }
  /**
   * Node tables in the property graph.
   *
   * @param GraphNodeTable[] $nodes
   */
  public function setNodes($nodes)
  {
    $this->nodes = $nodes;
  }
  /**
   * @return GraphNodeTable[]
   */
  public function getNodes()
  {
    return $this->nodes;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(PropertyGraph::class, 'Google_Service_Dataform_PropertyGraph');
