[Overview](../../README.md) / [Constructors](../../constructors.md) / [secret](../../constructors.md#secret) / documentAttributeVideo

# secret.documentAttributeVideo

```tl
secret.documentAttributeVideo#ef02ce6 flags:# round_message:flags.0?true duration:int w:int h:int = secret.DocumentAttribute;
```

* ID : `#0ef02ce6`
* Schema : Secret chats , Layer 66
* LiveProto TL : [tl.liveproto.dev/constructor/secret.documentAttributeVideo/](https://tl.liveproto.dev/constructor/secret.documentAttributeVideo/)

## Parameters

| Name | Type | Presence | Description |
| --- | --- | --- | --- |
| `flags` | `#` | Bit field |  |
| `round_message` | `true` | Flag `flags.0` |  |
| `duration` | `int` | Required |  |
| `w` | `int` | Required |  |
| `h` | `int` | Required |  |

## Type

[`secret.DocumentAttribute`](../../type/secret.DocumentAttribute/README.md)

Other constructors of this type : [`secret.documentAttributeImageSize`](../../constructor/secret.documentAttributeImageSize/README.md) , [`secret.documentAttributeAnimated`](../../constructor/secret.documentAttributeAnimated/README.md) , [`secret.documentAttributeSticker`](../../constructor/secret.documentAttributeSticker/README.md) , [`secret.documentAttributeAudio`](../../constructor/secret.documentAttributeAudio/README.md) , [`secret.documentAttributeFilename`](../../constructor/secret.documentAttributeFilename/README.md)

## Earlier versions

| Layer | Signature |
| --- | --- |
| 23 | `secret.documentAttributeVideo#5910cccb duration:int w:int h:int = secret.DocumentAttribute;` |

## Related

[`secret.documentAttributeAnimated`](../../constructor/secret.documentAttributeAnimated/README.md) , [`secret.documentAttributeAudio`](../../constructor/secret.documentAttributeAudio/README.md) , [`secret.documentAttributeFilename`](../../constructor/secret.documentAttributeFilename/README.md) , [`secret.documentAttributeSticker`](../../constructor/secret.documentAttributeSticker/README.md) , [`secret.documentAttributeImageSize`](../../constructor/secret.documentAttributeImageSize/README.md) , [`secret.decryptedMessageMediaDocument`](../../constructor/secret.decryptedMessageMediaDocument/README.md) , [`secret.decryptedMessageMediaVideo`](../../constructor/secret.decryptedMessageMediaVideo/README.md) , [`secret.decryptedMessageMediaExternalDocument`](../../constructor/secret.decryptedMessageMediaExternalDocument/README.md)
