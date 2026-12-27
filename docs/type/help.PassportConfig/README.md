[Overview](../../README.md) / [Types](../../types.md) / [help](../../types.md#help) / PassportConfig

# help.PassportConfig

Telegram passport configuration

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/help.PassportConfig/](https://tl.liveproto.dev/type/help.PassportConfig/)
* Telegram docs : [core.telegram.org/type/help.PassportConfig](https://core.telegram.org/type/help.PassportConfig)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`help.passportConfigNotModified`](../../constructor/help.passportConfigNotModified/README.md) | `#bfb9f457` | Password configuration not modified |
| [`help.passportConfig`](../../constructor/help.passportConfig/README.md) | `#a098d6af` | Telegram passport configuration |

## Signature

```tl
help.passportConfigNotModified#bfb9f457 = help.PassportConfig;
help.passportConfig#a098d6af hash:int countries_langs:DataJSON = help.PassportConfig;
```

## Used by

### Returned by 1

[`help.getPassportConfig`](../../method/help.getPassportConfig/README.md)

## Layer history

* [Layer 85](../../layer/85/README.md) : Added
