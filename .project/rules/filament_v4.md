add this rules for filament v4 standard standard in memory for next generation resource and page 

1- form method in resource must be use Schema class from use Filament\Schemas\Schema; like this  public static function form(Schema $form): Schema

2-layout class like Group,Grid,Section import use Filament\Schemas\Components\ package

3- table method actions actions is deprycated and use recordActions instead of
4- table method bulkActions is deprycated and use toolbarActions instead of

5- all table action like (ViewAction,DeleteAction,CreateAction,BulkActionGroup,DeleteBulkAction and custom Action) in filament v4 import from use Filament\Actions;


6-  dont use this class Forms\Components\Placeholder and in filament v4 deprycated and must be use class TextEntry and instead of use content use state method for manage content
