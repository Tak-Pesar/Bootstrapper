[Overview](../../README.md) / [Layers](../../layers.md) / Layer 47

# Layer 47

Compared with layer 46

* Date : 2016-02-12
* Source : [telegramdesktop/tdesktop](https://raw.githubusercontent.com/telegramdesktop/tdesktop/3579276b49267cc5d012198a112954b93623c3af/Telegram/SourceFiles/mtproto/scheme.tl)
* Files : `scheme.tl`
* Previous : [Layer 46](../../layer/46/README.md)
* Next : [Layer 48](../../layer/48/README.md)
* LiveProto TL : [tl.liveproto.dev/layer/47/](https://tl.liveproto.dev/layer/47/)

## Constructors `-9`

### Removed 9

```diff
- inputMediaUploadedThumbVideo#7780ddf9 file:InputFile thumb:InputFile duration:int w:int h:int mime_type:string caption:string = InputMedia;
- inputMediaUploadedVideo#82713fdf file:InputFile duration:int w:int h:int mime_type:string caption:string = InputMedia;
- inputMediaVideo#936a4ebd id:InputVideo caption:string = InputMedia;
- inputVideo#ee579652 id:long access_hash:long = InputVideo;
- inputVideoEmpty#5508ec75 = InputVideo;
- inputVideoFileLocation#3d0364ec id:long access_hash:long = InputFileLocation;
- messageMediaVideo#5bcf1675 video:Video caption:string = MessageMedia;
- video#f72887d3 id:long access_hash:long date:int duration:int mime_type:string size:int thumb:PhotoSize dc_id:int w:int h:int = Video;
- videoEmpty#c10658a8 id:long = Video;
```

## Types `-2`

### Removed 2

`InputVideo` , `Video`
