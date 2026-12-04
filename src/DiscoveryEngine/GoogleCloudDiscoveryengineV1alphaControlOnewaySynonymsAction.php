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

namespace Google\Service\DiscoveryEngine;

class GoogleCloudDiscoveryengineV1alphaControlOnewaySynonymsAction extends \Google\Collection
{
  protected $collection_key = 'terms';
  /**
   * Required. Defines a set of synonyms. Cannot contain duplicates. Can specify
   * up to 100 synonyms.
   *
   * @var string[]
   */
  public $synonyms;
  /**
   * Required. Terms from the search query. Will treat synonyms as their
   * synonyms. Not themselves synonyms of the synonyms. Can specify up to 100
   * terms.
   *
   * @var string[]
   */
  public $terms;

  /**
   * Required. Defines a set of synonyms. Cannot contain duplicates. Can specify
   * up to 100 synonyms.
   *
   * @param string[] $synonyms
   */
  public function setSynonyms($synonyms)
  {
    $this->synonyms = $synonyms;
  }
  /**
   * @return string[]
   */
  public function getSynonyms()
  {
    return $this->synonyms;
  }
  /**
   * Required. Terms from the search query. Will treat synonyms as their
   * synonyms. Not themselves synonyms of the synonyms. Can specify up to 100
   * terms.
   *
   * @param string[] $terms
   */
  public function setTerms($terms)
  {
    $this->terms = $terms;
  }
  /**
   * @return string[]
   */
  public function getTerms()
  {
    return $this->terms;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(GoogleCloudDiscoveryengineV1alphaControlOnewaySynonymsAction::class, 'Google_Service_DiscoveryEngine_GoogleCloudDiscoveryengineV1alphaControlOnewaySynonymsAction');
