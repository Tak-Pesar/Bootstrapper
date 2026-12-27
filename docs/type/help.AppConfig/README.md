[Overview](../../README.md) / [Types](../../types.md) / [help](../../types.md#help) / AppConfig

# help.AppConfig

Contains various client configuration parameters

* Schema : API
* LiveProto TL : [tl.liveproto.dev/type/help.AppConfig/](https://tl.liveproto.dev/type/help.AppConfig/)
* Telegram docs : [core.telegram.org/type/help.AppConfig](https://core.telegram.org/type/help.AppConfig)

## Constructors

| Constructor | ID | Description |
| --- | --- | --- |
| [`help.appConfigNotModified`](../../constructor/help.appConfigNotModified/README.md) | `#7cde641d` | The client configuration parameters haven't changed |
| [`help.appConfig`](../../constructor/help.appConfig/README.md) | `#dd18782e` | Contains various client configuration parameters |

## Signature

```tl
help.appConfigNotModified#7cde641d = help.AppConfig;
help.appConfig#dd18782e hash:int config:JSONValue = help.AppConfig;
```

## Used by

### Returned by 1

[`help.getAppConfig`](../../method/help.getAppConfig/README.md)

## Layer history

* [Layer 154](../../layer/154/README.md) : Added
