[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / cdnPublicKey

# cdnPublicKey

Public key to use only during handshakes to CDN DCs

```tl
cdnPublicKey#c982eaba dc_id:int public_key:string = CdnPublicKey;
```

* ID : `#c982eaba`
* Schema : API , Layer 233
* Added : [Layer 66](../../layer/66/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/cdnPublicKey/](https://tl.liveproto.dev/constructor/cdnPublicKey/)
* Telegram docs : [core.telegram.org/constructor/cdnPublicKey](https://core.telegram.org/constructor/cdnPublicKey)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `dc_id` | `int` | Required | CDN DC ID |
| `public_key` | `string` | Required | RSA public key |

## Type

[`CdnPublicKey`](../../type/CdnPublicKey/README.md)

## Related

[`inputPasskeyCredentialPublicKey`](../../constructor/inputPasskeyCredentialPublicKey/README.md) , [`cdnConfig`](../../constructor/cdnConfig/README.md) , [`privacyKeyAbout`](../../constructor/privacyKeyAbout/README.md) , [`privacyKeyBirthday`](../../constructor/privacyKeyBirthday/README.md) , [`privacyKeyForwards`](../../constructor/privacyKeyForwards/README.md) , [`publicForwardMessage`](../../constructor/publicForwardMessage/README.md) , [`publicForwardStory`](../../constructor/publicForwardStory/README.md) , [`inputPrivacyKeyAbout`](../../constructor/inputPrivacyKeyAbout/README.md)

## Layer history

* [Layer 66](../../layer/66/README.md) : Added
