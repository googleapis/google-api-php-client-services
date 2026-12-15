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

namespace Google\Service\CloudDataplex;

class GoogleCloudDataplexV1AspectTypeMetadataTemplateAnnotationsSearch extends \Google\Model
{
  /**
   * Optional. Marks a field as retrievable so that its value is returned in
   * SearchEntriesResult.aspect_field_values of semantic search results
   * (SearchEntriesRequest.semantic_search set to true). Can only be set on
   * primitive and enum fields, including the items of arrays and maps. Ignored
   * for aspect types whose data_classification is METADATA_AND_DATA.
   *
   * @var bool
   */
  public $retrievable;

  /**
   * Optional. Marks a field as retrievable so that its value is returned in
   * SearchEntriesResult.aspect_field_values of semantic search results
   * (SearchEntriesRequest.semantic_search set to true). Can only be set on
   * primitive and enum fields, including the items of arrays and maps. Ignored
   * for aspect types whose data_classification is METADATA_AND_DATA.
   *
   * @param bool $retrievable
   */
  public function setRetrievable($retrievable)
  {
    $this->retrievable = $retrievable;
  }
  /**
   * @return bool
   */
  public function getRetrievable()
  {
    return $this->retrievable;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudDataplexV1AspectTypeMetadataTemplateAnnotationsSearch::class, 'Google_Service_CloudDataplex_GoogleCloudDataplexV1AspectTypeMetadataTemplateAnnotationsSearch');
