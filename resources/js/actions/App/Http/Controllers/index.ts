import EmpleadoController from './EmpleadoController';
import Settings from './Settings';
const Controllers = {
    EmpleadoController: Object.assign(EmpleadoController, EmpleadoController),
    Settings: Object.assign(Settings, Settings),
};

export default Controllers;
