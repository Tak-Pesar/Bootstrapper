[Overview](../../README.md) / [Constructors](../../constructors.md) / [global](../../constructors.md#global) / cdnConfig

# cdnConfig

Configuration for CDN file downloads

```tl
cdnConfig#5725e40a public_keys:Vector<CdnPublicKey> = CdnConfig;
```

* ID : `#5725e40a`
* Schema : API , Layer 233
* Added : [Layer 66](../../layer/66/README.md)
* LiveProto TL : [tl.liveproto.dev/constructor/cdnConfig/](https://tl.liveproto.dev/constructor/cdnConfig/)
* Telegram docs : [core.telegram.org/constructor/cdnConfig](https://core.telegram.org/constructor/cdnConfig)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `public_keys` | `Vector<`[`CdnPublicKey`](../../type/CdnPublicKey/README.md)`>` | Required | Vector of public keys to use only during handshakes to CDN DCs |

## Type

[`CdnConfig`](../../type/CdnConfig/README.md)

## Related

[`config`](../../constructor/config/README.md) , [`updateConfig`](../../constructor/updateConfig/README.md) , [`cdnPublicKey`](../../constructor/cdnPublicKey/README.md)

## Layer history

* [Layer 66](../../layer/66/README.md) : Added
