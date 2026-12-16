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

namespace Google\Service\SQLAdmin;

class CustomerManagedCertificate extends \Google\Model
{
  /**
   * Unspecified certificate type.
   */
  public const CERTIFICATE_TYPE_CERTIFICATE_TYPE_UNSPECIFIED = 'CERTIFICATE_TYPE_UNSPECIFIED';
  /**
   * The x509 PEM-encoded certificate of the CA that signed the source database
   * server's certificate.
   */
  public const CERTIFICATE_TYPE_CERTIFICATE_TYPE_PEER_SERVER_CA = 'CERTIFICATE_TYPE_PEER_SERVER_CA';
  /**
   * The unencrypted PKCS#1 or PKCS#8 PEM-encoded private key associated with
   * the Client Certificate.
   */
  public const CERTIFICATE_TYPE_CERTIFICATE_TYPE_PEER_CLIENT_KEY = 'CERTIFICATE_TYPE_PEER_CLIENT_KEY';
  /**
   * The x509 PEM-encoded certificate used by the client to authenticate against
   * the source database server.
   */
  public const CERTIFICATE_TYPE_CERTIFICATE_TYPE_PEER_CLIENT_CERTIFICATE = 'CERTIFICATE_TYPE_PEER_CLIENT_CERTIFICATE';
  /**
   * Required. The certificate type.
   *
   * @var string
   */
  public $certificateType;
  /**
   * Required. Input only. The PEM-encoded certificate or key content in base64
   * format.
   *
   * @var string
   */
  public $content;
  /**
   * Output only. File path of the PEM-encoded certificate or key content on the
   * database virtual machine. This path can be used by database extensions or
   * plugins (for example, to configure `pglogical` in PostgreSQL) that need to
   * reference the certificate or key file directly on the VM's filesystem, ex:
   * certs/c1/server-ca.pem
   *
   * @var string
   */
  public $filePath;

  /**
   * Required. The certificate type.
   *
   * Accepted values: CERTIFICATE_TYPE_UNSPECIFIED,
   * CERTIFICATE_TYPE_PEER_SERVER_CA, CERTIFICATE_TYPE_PEER_CLIENT_KEY,
   * CERTIFICATE_TYPE_PEER_CLIENT_CERTIFICATE
   *
   * @param self::CERTIFICATE_TYPE_* $certificateType
   */
  public function setCertificateType($certificateType)
  {
    $this->certificateType = $certificateType;
  }
  /**
   * @return self::CERTIFICATE_TYPE_*
   */
  public function getCertificateType()
  {
    return $this->certificateType;
  }
  /**
   * Required. Input only. The PEM-encoded certificate or key content in base64
   * format.
   *
   * @param string $content
   */
  public function setContent($content)
  {
    $this->content = $content;
  }
  /**
   * @return string
   */
  public function getContent()
  {
    return $this->content;
  }
  /**
   * Output only. File path of the PEM-encoded certificate or key content on the
   * database virtual machine. This path can be used by database extensions or
   * plugins (for example, to configure `pglogical` in PostgreSQL) that need to
   * reference the certificate or key file directly on the VM's filesystem, ex:
   * certs/c1/server-ca.pem
   *
   * @param string $filePath
   */
  public function setFilePath($filePath)
  {
    $this->filePath = $filePath;
  }
  /**
   * @return string
   */
  public function getFilePath()
  {
    return $this->filePath;
  }
}

// Adding a class alias for backwards compatibility with the previous class name.
class_alias(CustomerManagedCertificate::class, 'Google_Service_SQLAdmin_CustomerManagedCertificate');
