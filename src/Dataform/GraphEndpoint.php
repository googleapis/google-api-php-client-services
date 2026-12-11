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

class GraphEndpoint extends \Google\Collection
{
  protected $collection_key = 'nodeColumns';
  /**
   * Join columns on the edge table.
   *
   * @var string[]
   */
  public $edgeColumns;
  /**
   * Referenced node table name.
   *
   * @var string
   */
  public $node;
  /**
   * Join columns on the node table.
   *
   * @var string[]
   */
  public $nodeColumns;

  /**
   * Join columns on the edge table.
   *
   * @param string[] $edgeColumns
   */
  public function setEdgeColumns($edgeColumns)
  {
    $this->edgeColumns = $edgeColumns;
  }
  /**
   * @return string[]
   */
  public function getEdgeColumns()
  {
    return $this->edgeColumns;
  }
  /**
   * Referenced node table name.
   *
   * @param string $node
   */
  public function setNode($node)
  {
    $this->node = $node;
  }
  /**
   * @return string
   */
  public function getNode()
  {
    return $this->node;
  }
  /**
   * Join columns on the node table.
   *
   * @param string[] $nodeColumns
   */
  public function setNodeColumns($nodeColumns)
  {
    $this->nodeColumns = $nodeColumns;
  }
  /**
   * @return string[]
   */
  public function getNodeColumns()
  {
    return $this->nodeColumns;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GraphEndpoint::class, 'Google_Service_Dataform_GraphEndpoint');
