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

class GraphEdgeTable extends \Google\Collection
{
  protected $collection_key = 'labels';
  protected $dataSourceType = Target::class;
  protected $dataSourceDataType = '';
  protected $destinationType = GraphEndpoint::class;
  protected $destinationDataType = '';
  /**
   * Edge table name.
   *
   * @var string
   */
  public $edgeName;
  /**
   * Key columns.
   *
   * @var string[]
   */
  public $keys;
  protected $labelsType = GraphLabel::class;
  protected $labelsDataType = 'array';
  protected $sourceType = GraphEndpoint::class;
  protected $sourceDataType = '';

  /**
   * Backing table.
   *
   * @param Target $dataSource
   */
  public function setDataSource(Target $dataSource)
  {
    $this->dataSource = $dataSource;
  }
  /**
   * @return Target
   */
  public function getDataSource()
  {
    return $this->dataSource;
  }
  /**
   * Destination endpoint.
   *
   * @param GraphEndpoint $destination
   */
  public function setDestination(GraphEndpoint $destination)
  {
    $this->destination = $destination;
  }
  /**
   * @return GraphEndpoint
   */
  public function getDestination()
  {
    return $this->destination;
  }
  /**
   * Edge table name.
   *
   * @param string $edgeName
   */
  public function setEdgeName($edgeName)
  {
    $this->edgeName = $edgeName;
  }
  /**
   * @return string
   */
  public function getEdgeName()
  {
    return $this->edgeName;
  }
  /**
   * Key columns.
   *
   * @param string[] $keys
   */
  public function setKeys($keys)
  {
    $this->keys = $keys;
  }
  /**
   * @return string[]
   */
  public function getKeys()
  {
    return $this->keys;
  }
  /**
   * Attached labels.
   *
   * @param GraphLabel[] $labels
   */
  public function setLabels($labels)
  {
    $this->labels = $labels;
  }
  /**
   * @return GraphLabel[]
   */
  public function getLabels()
  {
    return $this->labels;
  }
  /**
   * Source endpoint.
   *
   * @param GraphEndpoint $source
   */
  public function setSource(GraphEndpoint $source)
  {
    $this->source = $source;
  }
  /**
   * @return GraphEndpoint
   */
  public function getSource()
  {
    return $this->source;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GraphEdgeTable::class, 'Google_Service_Dataform_GraphEdgeTable');
